<?php

declare(strict_types=1);

require_once __DIR__ . '/../libs/BMWCarDataDescriptors.php';

/**
 * BMW Data Stream – Fahrzeugdaten live per BMW CarData Streaming (MQTT) in Symcon.
 *
 * Aufbau: Client Socket (TLS, customer.streaming-cardata.bmwgroup.com:9000) → diese Instanz.
 * Das MQTT-Protokoll (3.1.1) ist hier im Modul umgesetzt, damit das Passwort (id_token),
 * das BMW stündlich erneuert, ohne Umwege gesetzt werden kann.
 *
 * Autor: Peter Chrisben – Lizenz CC BY-NC-SA 4.0
 */
class BMWDataStream extends IPSModule
{
    private const CLIENT_SOCKET  = '{3CFF0FD9-E306-41DB-9B5A-9D06D38576C3}';
    private const TX_SOCKET     = '{79827379-F36E-4ADA-8A95-5F8D1DC92FA9}';

    private const URL_DEVICE    = 'https://customer.bmwgroup.com/gcdm/oauth/device/code';
    private const URL_TOKEN     = 'https://customer.bmwgroup.com/gcdm/oauth/token';
    private const URL_API       = 'https://api-cardata.bmwgroup.com';
    private const SCOPE         = 'authenticate_user openid cardata:api:read cardata:streaming:read';
    private const STREAM_HOST   = 'customer.streaming-cardata.bmwgroup.com';
    private const STREAM_PORT   = 9000;

    private const ARCHIVE_CONTROL = '{43192F0B-135B-4CE7-A0A7-1475603F3060}';

    private const CONTAINER_NAME = 'Symcon BMWCarData';
    private const API_DAY_LIMIT  = 50;

    // Instanzstatus
    private const ST_LOGIN_NEEDED   = 201;
    private const ST_LOGIN_EXPIRED  = 202;
    private const ST_STREAM_REFUSED = 203;
    private const ST_LOGIN_PENDING  = 204;
    private const ST_STREAM_DOWN    = 205;

    private const NAME_LAST_LIVE = 'Zuletzt live vom Auto';

    // Zeitstempel eines API-Werts höchstens so viele Sekunden vor der Abfrage = von BMW berechnet, nicht gemessen
    private const CALC_WINDOW = 5;
    private const CALC_CONFIRM = 2;   // so oft beobachtet → Wert gilt als berechnet, keine Zeitpunkt-Variable

    private const OUTAGE_WARN_AFTER = 600;   // eigene Warnung, wenn der Stream länger als 10 Minuten weg ist

    // Wartezeit vor dem nächsten Anmeldeversuch am Stream nach Fehlschlägen (Sekunden) – schnelle
    // Wiederholungen können bei BMW zur Sperre des Kontos führen
    private const RETRY_DELAYS = [30, 60, 120, 300];

    // Werte der Variable „Verbindung“
    private const CONN_CONNECTED  = 0;
    private const CONN_CONNECTING = 1;
    private const CONN_DOWN       = 2;
    private const CONN_LOGIN      = 3;

    public function Create()
    {
        parent::Create();

        $this->RegisterPropertyString('ClientID', '');
        $this->RegisterPropertyString('VIN', '');
        $this->RegisterPropertyBoolean('CreateVariables', true);
        $this->RegisterPropertyBoolean('Translate', true);
        $this->RegisterPropertyBoolean('ShowValueTime', false);
        $this->RegisterPropertyBoolean('SortVariables', true);
        $this->RegisterPropertyBoolean('GroupFolders', true);
        $this->RegisterPropertyString('ValueSelection', '[]');
        $this->RegisterPropertyBoolean('FetchTripEnd', true);
        $this->RegisterPropertyBoolean('FetchCharging', true);
        $this->RegisterPropertyInteger('FetchHours', 2);
        $this->RegisterPropertyInteger('KeepAlive', 60);

        $this->RegisterAttributeString('AccessToken', '');
        $this->RegisterAttributeString('RefreshToken', '');
        $this->RegisterAttributeString('IdToken', '');
        $this->RegisterAttributeString('GCID', '');
        $this->RegisterAttributeInteger('TokenExpires', 0);
        $this->RegisterAttributeString('DeviceLogin', '');
        $this->RegisterAttributeString('ContainerID', '');
        $this->RegisterAttributeString('ApiQuota', '');
        $this->RegisterAttributeString('Descriptors', '[]');
        $this->RegisterAttributeString('AutoNames', '{}');
        $this->RegisterAttributeString('Meta', '{}');
        $this->RegisterAttributeString('HiddenValues', '');
        $this->RegisterAttributeString('Stash', '{}');
        $this->RegisterAttributeString('ApiTried', '{}');
        $this->RegisterAttributeString('Outage', '');       // offene Störung des Streams (für die grüne Meldung, auch nach Neustart)
        $this->RegisterAttributeString('LoginAlarm', '');   // offene Warnung zur Anmeldung
        $this->RegisterAttributeString('DetectedVIN', '');  // automatisch erkannte VIN (Feld „VIN“ leer = diese verwenden)
        $this->RegisterAttributeString('ContainerSig', '');
        $this->RegisterAttributeInteger('LastAutoFetch', 0);

        $this->RegisterTimer('TokenRefresh', 0, 'BMWCD_RefreshTokens($_IPS[\'TARGET\']);');
        $this->RegisterTimer('LoginPoll', 0, 'BMWCD_PollLogin($_IPS[\'TARGET\']);');
        $this->RegisterTimer('KeepAlive', 0, 'BMWCD_KeepAlive($_IPS[\'TARGET\']);');
        $this->RegisterTimer('AutoFetch', 0, 'IPS_RequestAction($_IPS[\'TARGET\'], \'AutoFetch\', \'regelmäßig\');');
        $this->RegisterTimer('EventFetch', 0, 'IPS_RequestAction($_IPS[\'TARGET\'], \'AutoFetch\', \'Ereignis\');');

        $this->RequireParent(self::CLIENT_SOCKET);
    }

    public function ApplyChanges()
    {
        parent::ApplyChanges();

        foreach ($this->GetMessageList() as $senderID => $messages) {
            foreach ($messages as $message) {
                $this->UnregisterMessage($senderID, $message);
            }
        }
        $this->RegisterMessage(0, IPS_KERNELSTARTED);
        $this->RegisterMessage($this->InstanceID, FM_CONNECT);
        $this->RegisterMessage($this->InstanceID, FM_DISCONNECT);

        if (IPS_GetKernelRunlevel() !== KR_READY) {
            return;
        }

        if (@$this->GetIDForIdent('StreamConnected')) {
            $this->UnregisterVariable('StreamConnected');   // ersetzt durch „Verbindung“ (Build 11)
        }
        $this->RegisterVariableInteger('Connection', 'Verbindung', $this->ConnectionPresentation(), 1);
        $this->RegisterVariableInteger('LastMessage', self::NAME_LAST_LIVE, '~UnixTimestamp', 2);
        $lastID = $this->GetIDForIdent('LastMessage');
        if (IPS_GetName($lastID) === 'Letzte Daten') {
            IPS_SetName($lastID, self::NAME_LAST_LIVE);   // alter automatischer Name (bis Build 16); eigene Namen bleiben
        }
        $this->RegisterVariableInteger('ApiCallsLeft', 'API-Abrufe heute übrig', [
            'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
            'SUFFIX'       => ' von ' . self::API_DAY_LIMIT,
            'DIGITS'       => 0
        ], 3);
        $this->RegisterVariableInteger('LastApiFetch', 'Letzter API-Abruf', '~UnixTimestamp', 4);
        $this->UpdateApiVariable();
        $this->RemoveHiddenVariables();
        $this->RemoveTimeVariables();
        $this->RestoreShownVariables();
        $this->ArrangeGroupFolders();
        $this->ApplyTranslation();
        $this->SortValueVariables();

        $parentID = $this->GetParentID();
        if ($parentID > 0) {
            $this->RegisterMessage($parentID, IM_CHANGESTATUS);
        }

        // Eine laufende Stream-Verbindung bleibt bestehen („Änderungen übernehmen“ soll sie nicht unterbrechen)
        if (!$this->ParentActive()) {
            $this->SetBuffer('Rx', '');
            $this->SetMqttState(false);
        }

        if (trim($this->ReadPropertyString('ClientID')) === '') {
            $this->StopAll();
            $this->SetStatusIfChanged(104);
            return;
        }

        if ($this->ReadAttributeString('RefreshToken') === '') {
            $this->StopAll();
            $this->SetStatusIfChanged($this->LoginPending() ? self::ST_LOGIN_PENDING : self::ST_LOGIN_NEEDED);
            return;
        }

        $this->SetStatusIfChanged($this->OutageWarned() ? self::ST_STREAM_DOWN : 102);
        $this->UpdateConnection();
        $this->ScheduleTokenRefresh();
        $this->SetTimerInterval('KeepAlive', max(10, intdiv($this->ReadPropertyInteger('KeepAlive'), 2)) * 1000);
        $this->SetTimerInterval('AutoFetch', $this->ReadPropertyInteger('FetchHours') > 0 ? 5 * 60 * 1000 : 0);

        // Abgelaufenes Token zuerst erneuern, sonst Socket öffnen
        if ($this->ReadAttributeInteger('TokenExpires') - 120 < time()) {
            $this->RefreshTokens();
            return;
        }
        $this->ConfigureSocket(true);
        if (!$this->ParentActive()) {
            return;
        }
        if ($this->GetBuffer('MqttConnected') === '') {
            // Zustand der laufenden Verbindung unbekannt (z. B. direkt nach einem Modul-Update):
            // kein CONNECT auf eine womöglich schon angemeldete Verbindung – BMW würde sonst trennen.
            // Socket sauber neu öffnen, die Anmeldung folgt bei IM_CHANGESTATUS 102.
            $this->SendDebug('MQTT', 'Verbindungszustand unbekannt → Socket neu öffnen', 0);
            $this->Reconnect();
        } elseif (!$this->MqttConnected()) {
            if ((int) $this->GetBuffer('ConnectSent') === 0) {
                $this->MqttConnect();
            }
        } elseif ($this->GetBuffer('Topic') !== $this->StreamTopic()) {
            $this->SendDebug('MQTT', 'VIN geändert → neu verbinden', 0);
            $this->Reconnect();
        }
    }

    public function MessageSink($TimeStamp, $SenderID, $Message, $Data)
    {
        if (!IPS_InstanceExists($this->InstanceID)) {
            return;   // Instanz wird gerade gelöscht – Symcon meldet dabei noch FM_DISCONNECT
        }
        switch ($Message) {
            case IPS_KERNELSTARTED:
            case FM_CONNECT:
            case FM_DISCONNECT:
                $this->ApplyChanges();
                break;
            case IM_CHANGESTATUS:
                if ($SenderID === $this->GetParentID()) {
                    if ((int) $Data[0] === 102) {
                        $this->SendDebug('Socket', 'Verbindung offen → MQTT-Anmeldung', 0);
                        $this->SetBuffer('Rx', '');
                        $this->SetMqttState(false);   // neue TCP-Verbindung → neu anmelden
                        $this->MqttConnect();
                    } else {
                        $this->SendDebug('Socket', 'Verbindung getrennt (Status ' . $Data[0] . ')', 0);
                        if ((int) $Data[0] >= 200) {
                            // Fehlerzustand des Client Socket – Symcon schreibt dazu selbst eine Meldung ins Log
                            $this->MarkOutage('Verbindung zu BMW getrennt', true);
                        }
                        $this->SetMqttState(false);
                    }
                }
                break;
        }
    }

    public function GetConfigurationForParent(): string
    {
        $open = $this->ReadAttributeString('RefreshToken') !== '' && trim($this->ReadPropertyString('ClientID')) !== '';
        $config = ['Host' => self::STREAM_HOST, 'Port' => self::STREAM_PORT, 'Open' => $open];
        $parentID = $this->GetParentID();
        if ($parentID > 0) {
            $current = json_decode(IPS_GetConfiguration($parentID), true) ?: [];
            foreach ($this->SslKeys($current) as $key) {
                $config[$key] = true;
            }
        }
        return json_encode($config);
    }

    public function GetConfigurationForm()
    {
        $form = json_decode((string) file_get_contents(__DIR__ . '/form.json'), true);

        $login = $this->GetPendingLogin();
        $loggedIn = $this->ReadAttributeString('RefreshToken') !== '';
        $rows = $this->BuildValueRows(null);
        $shown = count(array_filter($rows, fn($r) => $r['Show']));

        $this->WalkForm($form['elements'], $form['actions'], function (array &$item) use ($login, $loggedIn, $rows, $shown): void {
            switch ($item['name'] ?? '') {
                case 'VersionLine':
                    $item['caption'] = $this->VersionText();
                    break;
                case 'VinInfo':
                    $item['caption'] = $this->VinInfoText();
                    $item['visible'] = $item['caption'] !== '';
                    break;
                case 'Overview':
                    $item['caption'] = $this->OverviewText();
                    break;
                case 'SetupPanel':
                    // Einrichtung nur aufgeklappt, solange noch nicht angemeldet
                    $item['expanded'] = !$loggedIn || $login !== null;
                    $item['caption'] = $loggedIn ? 'Einrichtung (angemeldet)' : 'Einrichtung';
                    break;
                case 'LoginState':
                    $item['caption'] = $this->LoginStateText();
                    break;
                case 'LoginHint':
                    $item['visible'] = $login !== null;
                    if ($login !== null) {
                        $item['caption'] = $this->LoginHintText($login);
                    }
                    break;
                case 'LoginLink':
                    $item['visible'] = $login !== null;
                    $item['value'] = $login['link'] ?? '';
                    break;
                case 'LoginButton':
                    $item['caption'] = $loggedIn ? 'Erneut anmelden' : 'Bei BMW anmelden';
                    break;
                case 'ValuePanel':
                    $item['caption'] = count($rows) === 0
                        ? 'Werte auswählen (noch keine Werte von BMW empfangen)'
                        : 'Werte auswählen (' . $shown . ' von ' . count($rows) . ' angezeigt)';
                    $item['expanded'] = $loggedIn && count($rows) > 0;
                    break;
                case 'ValueSelection':
                    $item['values'] = $rows;
                    break;
            }
        });
        return json_encode($form);
    }

    /** Ruft $callback für jedes Formularelement auf (auch in Panels und Zeilen) */
    private function WalkForm(array &$elements, array &$actions, callable $callback): void
    {
        $walk = function (array &$items) use (&$walk, $callback): void {
            foreach ($items as &$item) {
                $callback($item);
                if (isset($item['items']) && is_array($item['items'])) {
                    $walk($item['items']);
                }
            }
            unset($item);
        };
        $walk($elements);
        $walk($actions);
    }

    /** Überblickszeile oben im Formular, z. B. „● Stream verbunden · Ladestand 49 % · Lädt nicht · letzte Daten 06.10. 08:12 · API heute noch 44“ */
    private function OverviewText(): string
    {
        if (trim($this->ReadPropertyString('ClientID')) === '') {
            return 'Noch nicht eingerichtet – bitte unter „Einrichtung“ die Client ID eintragen.';
        }
        if ($this->GetPendingLogin() !== null) {
            return '… Warte auf Bestätigung der Anmeldung im Browser (siehe „Einrichtung“).';
        }
        if ($this->ReadAttributeString('RefreshToken') === '') {
            return $this->GetStatus() === self::ST_LOGIN_EXPIRED
                ? '✖ Anmeldung abgelaufen – bitte unter „Einrichtung“ erneut anmelden.'
                : 'Noch nicht angemeldet – bitte unter „Einrichtung“ auf „Bei BMW anmelden“ klicken.';
        }
        $outage = $this->ReadOutage();
        if ($this->MqttConnected()) {
            $parts = ['● Stream verbunden'];
        } elseif ($outage !== []) {
            $parts = ['✖ Stream unterbrochen seit ' . $this->SinceText((int) ($outage['since'] ?? time()))];
        } else {
            $parts = ['… Stream verbindet'];
        }
        foreach (['vehicle.drivetrain.batteryManagement.header', 'vehicle.powertrain.electric.battery.stateOfCharge.displayed'] as $soc) {
            $id = $this->VarID(BMWCarDataDescriptors::Ident($soc));
            if ($id) {
                $parts[] = 'Ladestand ' . GetValueFormatted($id);
                break;
            }
        }
        $id = $this->VarID(BMWCarDataDescriptors::Ident('vehicle.drivetrain.electricEngine.charging.status'));
        if ($id) {
            $parts[] = GetValueFormatted($id);
        }
        $last = @$this->GetIDForIdent('LastMessage') ? (int) $this->GetValue('LastMessage') : 0;
        $parts[] = 'Auto zuletzt live ' . ($last > 0 ? date('d.m. H:i', $last) : 'noch nie');
        $api = @$this->GetIDForIdent('LastApiFetch') ? (int) $this->GetValue('LastApiFetch') : 0;
        $parts[] = 'API zuletzt ' . ($api > 0 ? date('d.m. H:i', $api) : 'noch nie');
        $parts[] = 'API heute noch ' . $this->ApiCallsLeft();
        return implode('  ·  ', $parts);
    }

    /** Alle Häkchen in der Liste „Werte auswählen“ setzen (true) oder entfernen (false). Wirksam nach „Änderungen übernehmen“. */
    public function SelectAllValues(bool $show): void
    {
        $this->UpdateFormField('ValueSelection', 'values', json_encode($this->BuildValueRows($show)));
    }

    public function RequestAction($Ident, $Value)
    {
        switch ($Ident) {
            case 'SyncSelection':
                break;   // Timer bis Build 15 – ein noch anstehender Aufruf wird ignoriert
            case 'AutoFetch':
                if ((string) $Value === 'Ereignis') {
                    $this->SetTimerInterval('EventFetch', 0);
                }
                $this->AutoFetch((string) $Value);
                break;
            default:
                throw new Exception('Ungültiger Ident: ' . $Ident);
        }
    }

    // ================================================================ Anmeldung (Device Code Flow)

    /** Startet die Anmeldung: holt einen Code, den man im Browser bei BMW bestätigt. */
    public function StartLogin(): bool
    {
        $clientID = trim($this->ReadPropertyString('ClientID'));
        if ($clientID === '') {
            $this->UpdateFormField('LoginHint', 'visible', true);
            $this->UpdateFormField('LoginHint', 'caption', 'Bitte zuerst die Client ID eintragen und „Änderungen übernehmen“ klicken.');
            return false;
        }

        $verifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        [$code, $body] = $this->HttpRequest('POST', self::URL_DEVICE, [
            'Accept: application/json',
            'Content-Type: application/x-www-form-urlencoded'
        ], http_build_query([
            'client_id'             => $clientID,
            'response_type'         => 'device_code',
            'scope'                 => self::SCOPE,
            'code_challenge'        => $challenge,
            'code_challenge_method' => 'S256'
        ]));
        $data = json_decode($body, true);
        if ($code !== 200 || !is_array($data) || !isset($data['device_code'], $data['user_code'])) {
            $text = 'Anmeldung konnte nicht gestartet werden (HTTP ' . $code . '). ' . $this->ErrorText($data)
                . ' Ist der CarData Client im BMW-Portal aktiv und die Client ID richtig?';
            $this->LogMessage('BMW Data Stream: ' . $text, KL_WARNING);
            $this->SetLoginAlarm('Anmeldung');
            $this->UpdateFormField('LoginHint', 'visible', true);
            $this->UpdateFormField('LoginHint', 'caption', $text);
            return false;
        }

        $uri = (string) ($data['verification_uri_complete'] ?? '');
        if ($uri === '') {
            $base = (string) ($data['verification_uri'] ?? 'https://customer.bmwgroup.com/oneid/link');
            $uri = $base . (strpos($base, '?') === false ? '?' : '&') . 'user_code=' . rawurlencode((string) $data['user_code']);
        }
        $login = [
            'device_code' => (string) $data['device_code'],
            'user_code'   => (string) $data['user_code'],
            'link'        => $uri,
            'verifier'    => $verifier,
            'interval'    => max(5, (int) ($data['interval'] ?? 5)),
            'expires'     => time() + (int) ($data['expires_in'] ?? 300)
        ];
        $this->WriteAttributeString('DeviceLogin', json_encode($login));
        $this->SetTimerInterval('LoginPoll', $login['interval'] * 1000);
        $this->SetStatusIfChanged(self::ST_LOGIN_PENDING);

        $this->UpdateFormField('LoginHint', 'visible', true);
        $this->UpdateFormField('LoginHint', 'caption', $this->LoginHintText($login));
        $this->UpdateFormField('LoginLink', 'visible', true);
        $this->UpdateFormField('LoginLink', 'value', $uri);
        $this->SendDebug('Login', 'Code ' . $login['user_code'] . ' – Link ' . $uri, 0);
        return true;
    }

    /** Wird per Timer aufgerufen, bis die Anmeldung im Browser bestätigt wurde. */
    public function PollLogin(): bool
    {
        $login = $this->GetPendingLogin();
        if ($login === null) {
            $this->SetTimerInterval('LoginPoll', 0);
            if ($this->ReadAttributeString('RefreshToken') === '') {
                $this->SetStatusIfChanged(self::ST_LOGIN_NEEDED);
            }
            return false;
        }

        [$code, $body] = $this->HttpRequest('POST', self::URL_TOKEN, [
            'Accept: application/json',
            'Content-Type: application/x-www-form-urlencoded'
        ], http_build_query([
            'client_id'     => trim($this->ReadPropertyString('ClientID')),
            'device_code'   => $login['device_code'],
            'grant_type'    => 'urn:ietf:params:oauth:grant-type:device_code',
            'code_verifier' => $login['verifier']
        ]));
        $data = json_decode($body, true);

        if ($code === 200 && is_array($data) && isset($data['refresh_token'])) {
            $this->SetTimerInterval('LoginPoll', 0);
            $this->WriteAttributeString('DeviceLogin', '');
            $this->StoreTokens($data);
            if (!$this->ClearLoginAlarm()) {
                $this->LogMessage('BMW Data Stream: Anmeldung bei BMW erfolgreich.', KL_NOTIFY);   // KL_MESSAGE zeigt das Statusprotokoll nicht
            }
            $this->UpdateFormField('LoginHint', 'visible', false);
            $this->UpdateFormField('LoginLink', 'visible', false);
            $this->UpdateFormField('LoginState', 'caption', $this->LoginStateText());

            if ($this->EffectiveVIN() === '') {
                $this->DetectVIN();          // merkt die VIN und ruft ApplyChanges auf
            } else {
                $this->ApplyChanges();
            }
            return true;
        }

        $error = is_array($data) ? (string) ($data['error'] ?? '') : '';
        switch ($error) {
            case 'authorization_pending':
                return false;
            case 'slow_down':
                $login['interval'] += 5;
                $this->WriteAttributeString('DeviceLogin', json_encode($login));
                $this->SetTimerInterval('LoginPoll', $login['interval'] * 1000);
                return false;
            default:
                $this->SetTimerInterval('LoginPoll', 0);
                $this->WriteAttributeString('DeviceLogin', '');
                $text = 'Anmeldung fehlgeschlagen: ' . $this->ErrorText($data) . ' Bitte erneut auf „Bei BMW anmelden“ klicken.';
                $this->LogMessage('BMW Data Stream: ' . $text, KL_WARNING);
                $this->SetLoginAlarm('Anmeldung');
                $this->UpdateFormField('LoginHint', 'caption', $text);
                $this->SetStatusIfChanged($this->ReadAttributeString('RefreshToken') === '' ? self::ST_LOGIN_NEEDED : 102);
                return false;
        }
    }

    /** Erneuert die Tokens (läuft automatisch alle 45 Minuten). */
    public function RefreshTokens(): bool
    {
        $refresh = $this->ReadAttributeString('RefreshToken');
        if ($refresh === '') {
            return false;
        }
        $key = 'BMWCD_' . $this->InstanceID . '_Token';
        if (!IPS_SemaphoreEnter($key, 10000)) {
            return false;
        }
        try {
            [$code, $body] = $this->HttpRequest('POST', self::URL_TOKEN, [
                'Accept: application/json',
                'Content-Type: application/x-www-form-urlencoded'
            ], http_build_query([
                'client_id'     => trim($this->ReadPropertyString('ClientID')),
                'grant_type'    => 'refresh_token',
                'refresh_token' => $refresh
            ]));
            $data = json_decode($body, true);

            if ($code === 200 && is_array($data) && isset($data['access_token'])) {
                $this->StoreTokens($data);
                $this->SendDebug('Token', 'erneuert, gültig bis ' . date('H:i:s', $this->ReadAttributeInteger('TokenExpires')), 0);
                $this->SetStatusIfChanged(102);
                $this->ScheduleTokenRefresh();
                // Neues Passwort → Stream neu verbinden
                $this->Reconnect();
                return true;
            }

            if ($code >= 400 && $code < 500) {
                // Refresh Token ungültig → neu anmelden
                $this->LogMessage('BMW Data Stream: Token-Erneuerung abgelehnt (' . $this->ErrorText($data) . '). Bitte in der Instanz neu bei BMW anmelden.', KL_ERROR);
                $this->SetLoginAlarm('Token');
                $this->WriteAttributeString('RefreshToken', '');
                $this->StopAll();
                $this->SetStatusIfChanged(self::ST_LOGIN_EXPIRED);
                return false;
            }

            // Netzwerk/Serverfehler → in 2 Minuten erneut
            $this->SendDebug('Token', 'Fehler HTTP ' . $code . ', neuer Versuch in 2 Minuten', 0);
            $this->SetTimerInterval('TokenRefresh', 120 * 1000);
            return false;
        } finally {
            IPS_SemaphoreLeave($key);
        }
    }

    /** Meldet ab und löscht alle gespeicherten Tokens. */
    public function Logout(): bool
    {
        $this->SetMqttState(false);
        foreach (['AccessToken', 'RefreshToken', 'IdToken', 'GCID', 'DeviceLogin', 'ContainerID'] as $attr) {
            $this->WriteAttributeString($attr, '');
        }
        $this->WriteAttributeInteger('TokenExpires', 0);
        $this->ApplyChanges();
        $this->UpdateFormField('LoginState', 'caption', $this->LoginStateText());
        return true;
    }

    // ================================================================ Stream (MQTT 3.1.1)

    /** Stream-Verbindung neu aufbauen (z. B. nach Token-Erneuerung). */
    public function Reconnect(): bool
    {
        if ($this->ReadAttributeString('IdToken') === '') {
            return false;
        }
        // Kein MQTT-DISCONNECT vorweg: BMW schließt dann sofort und der Client Socket meldet
        // „Fehler beim Lesen: End of file“. Socket direkt schließen und neu öffnen.
        $this->SetMqttState(false);
        $this->ConfigureSocket(false);
        $this->ConfigureSocket(true);
        // Die Anmeldung (CONNECT) erfolgt, sobald der Socket wieder offen meldet (IM_CHANGESTATUS),
        // sonst spätestens über die Verbindungsüberwachung.
        return true;
    }

    /** Hält die Verbindung (PINGREQ) und überwacht sie. Läuft per Timer. */
    public function KeepAlive(): bool
    {
        $this->UpdateApiVariable();   // setzt den Zähler nach Mitternacht zurück
        if ($this->ReadAttributeString('RefreshToken') === '') {
            return false;
        }
        $this->CheckOutageDuration();
        if ($this->ReadAttributeInteger('TokenExpires') - 60 < time()) {
            return $this->RefreshTokens();
        }
        if (!$this->ParentActive()) {
            $this->ConfigureSocket(true);
            return false;
        }
        $keepAlive = $this->ReadPropertyInteger('KeepAlive');
        $lastRx = (int) $this->GetBuffer('LastRx');

        if (!$this->MqttConnected()) {
            $sent = (int) $this->GetBuffer('ConnectSent');
            if ($sent === 0) {
                $this->MqttConnect();
            } elseif (time() - $sent > 20) {
                // Anmeldung hängt → Verbindung komplett neu aufbauen (kein zweites CONNECT auf derselben Verbindung)
                $this->MarkOutage('BMW antwortet nicht auf die Anmeldung', false);
                $this->DelayNextConnect();
                $this->Reconnect();
            }
            return false;
        }
        if ($lastRx > 0 && time() - $lastRx > (int) ($keepAlive * 1.5)) {
            $this->SendDebug('MQTT', 'Keine Antwort vom Server → neu verbinden', 0);
            $this->MarkOutage('BMW antwortet nicht mehr', false);
            return $this->Reconnect();
        }
        $this->SendPacket("\xC0\x00");   // PINGREQ
        return true;
    }

    public function ReceiveData($JSONString)
    {
        $data = json_decode($JSONString, true);
        $chunk = mb_convert_encoding((string) ($data['Buffer'] ?? ''), 'ISO-8859-1', 'UTF-8');
        if ($chunk === '') {
            return '';
        }
        $key = 'BMWCD_' . $this->InstanceID . '_Rx';
        if (!IPS_SemaphoreEnter($key, 5000)) {
            return '';
        }
        try {
            $buffer = $this->GetBuffer('Rx') . $chunk;
            $packets = [];
            while (($packet = $this->TakePacket($buffer)) !== null) {
                $packets[] = $packet;
            }
            $this->SetBuffer('Rx', $buffer);
        } finally {
            IPS_SemaphoreLeave($key);
        }
        $this->SetBuffer('LastRx', (string) time());
        foreach ($packets as $packet) {
            $this->HandlePacket($packet[0], $packet[1]);
        }
        return '';
    }

    // ================================================================ REST-API (begrenzt auf 50 Abrufe/Tag)

    /** Ruft die aktuellen Werte einmalig über die CarData-API ab (zählt gegen 50 Abrufe/Tag). */
    public function FetchCurrentValues(): bool
    {
        $count = $this->FetchAll('von Hand');
        if ($count < 0) {
            return false;
        }
        $this->UpdateFormField('ApiResult', 'caption', $count . ' Werte abgerufen. Heute noch ' . $this->ApiCallsLeft() . ' API-Abrufe frei.');
        return true;
    }

    /** Alle angezeigten Werte über die API holen. Rückgabe: Anzahl Werte, -1 bei Fehler. */
    private function FetchAll(string $reason): int
    {
        $vin = $this->EffectiveVIN();
        if ($vin === '' || !$this->EnsureAccessToken()) {
            $this->UpdateFormField('ApiResult', 'caption', 'Abruf nicht möglich: nicht angemeldet oder keine VIN.');
            return -1;
        }
        $containerID = $this->EnsureContainer();
        if ($containerID === '') {
            $this->UpdateFormField('ApiResult', 'caption', 'Abruf nicht möglich: Daten-Container konnte nicht angelegt werden (siehe Debug).');
            return -1;
        }
        $fetchedAt = time();
        [$code, $data] = $this->ApiRequest('GET', '/customers/vehicles/' . rawurlencode($vin) . '/telematicData?containerId=' . rawurlencode($containerID));
        if ($code === 404 || ($code === 400 && strpos(json_encode($data), 'CU-105') !== false)) {
            $this->WriteAttributeString('ContainerID', '');   // Container ungültig → beim nächsten Mal neu anlegen
            $this->WriteAttributeString('ContainerSig', '');
        }
        if ($code !== 200 || !is_array($data)) {
            $this->UpdateFormField('ApiResult', 'caption', 'Abruf fehlgeschlagen (HTTP ' . $code . '). ' . $this->ErrorText($data));
            return -1;
        }
        $values = $data['telematicData'] ?? ($data['data'] ?? []);
        $count = is_array($values) ? $this->ProcessValues($values, false, $fetchedAt) : 0;
        $this->SetValue('LastApiFetch', time());
        $this->SendDebug('API', 'Abruf (' . $reason . '): ' . $count . ' Werte', 0);
        return $count;
    }

    /** Automatischer Abruf: nach Fahrtende/Laden (Ereignis) oder regelmäßig. Hält 10 Abrufe Reserve. */
    private function AutoFetch(string $reason): void
    {
        if ($this->ReadAttributeString('RefreshToken') === '' || $this->ApiCallsLeft() <= 10) {
            return;
        }
        $last = max($this->ReadAttributeInteger('LastAutoFetch'), @$this->GetIDForIdent('LastApiFetch') ? (int) $this->GetValue('LastApiFetch') : 0);
        if ($reason === 'regelmäßig') {
            $hours = $this->ReadPropertyInteger('FetchHours');
            if ($hours <= 0 || time() - $last < $hours * 3600) {
                return;
            }
        } elseif (time() - $last < 10 * 60) {
            return;   // höchstens alle 10 Minuten nach Ereignissen
        }
        $this->WriteAttributeInteger('LastAutoFetch', time());
        $this->FetchAll($reason);
    }

    /** Ereignisse im Stream, nach denen BMW frische Werte über die API bereithält (Fahrtende, Laden beginnt/endet) */
    private function CheckFetchEvents(string $descriptor, $value): void
    {
        $watch = ['vehicle.isMoving', 'vehicle.drivetrain.engine.isActive', 'vehicle.drivetrain.engine.isIgnitionOn', 'vehicle.drivetrain.electricEngine.charging.status'];
        if (!in_array($descriptor, $watch, true)) {
            return;
        }
        $prev = json_decode($this->GetBuffer('Prev'), true) ?: [];
        $old = $prev[$descriptor] ?? null;
        $prev[$descriptor] = $value;
        $this->SetBuffer('Prev', json_encode($prev));
        if ($old === null || $old === $value) {
            return;
        }
        $event = '';
        if ($this->ReadPropertyBoolean('FetchTripEnd') && $descriptor !== 'vehicle.drivetrain.electricEngine.charging.status'
            && $value === false && $old === true) {
            $event = 'Fahrtende';
        }
        if ($this->ReadPropertyBoolean('FetchCharging') && $descriptor === 'vehicle.drivetrain.electricEngine.charging.status'
            && ($value === 'CHARGINGACTIVE' || $old === 'CHARGINGACTIVE')) {
            $event = $value === 'CHARGINGACTIVE' ? 'Laden gestartet' : 'Laden beendet';
        }
        if ($event !== '') {
            // eine Minute warten, bis BMW die neuen Werte bereithält
            $this->SendDebug('API', $event . ' → Abruf in 60 s', 0);
            $this->SetTimerInterval('EventFetch', 60 * 1000);
        }
    }

    /**
     * Liest die Fahrzeuge des Kontos und merkt sich die erste VIN (1 API-Abruf).
     * Das Feld „VIN“ im Formular bleibt unverändert – es gehört dem Benutzer; leer = die erkannte VIN verwenden.
     */
    public function DetectVIN(): bool
    {
        if (!$this->EnsureAccessToken()) {
            return false;
        }
        [$code, $data] = $this->ApiRequest('GET', '/customers/vehicles/mappings');
        if ($code !== 200 || !is_array($data)) {
            $this->SendDebug('VIN', 'Fahrzeugliste nicht abrufbar (HTTP ' . $code . ')', 0);
            $this->ApplyChanges();
            return false;
        }
        $list = isset($data['mappings']) ? $data['mappings'] : (isset($data['vehicles']) ? $data['vehicles'] : $data);
        $vins = [];
        foreach ((array) $list as $entry) {
            if (is_array($entry) && isset($entry['vin'])) {
                $type = strtoupper((string) ($entry['mappingType'] ?? 'PRIMARY'));
                if ($type === 'PRIMARY') {
                    $vins[] = (string) $entry['vin'];
                }
            }
        }
        $this->SendDebug('VIN', 'Gefunden: ' . implode(', ', $vins), 0);
        if (count($vins) === 0) {
            $this->ApplyChanges();
            return false;
        }
        $this->WriteAttributeString('DetectedVIN', $vins[0]);
        $this->UpdateFormField('VinInfo', 'caption', $this->VinInfoText());
        $this->UpdateFormField('VinInfo', 'visible', true);
        $this->ApplyChanges();
        return true;
    }

    /** Wirksame VIN: Eingabe im Formular, sonst die automatisch erkannte */
    private function EffectiveVIN(): string
    {
        $vin = trim($this->ReadPropertyString('VIN'));
        return $vin !== '' ? $vin : $this->ReadAttributeString('DetectedVIN');
    }

    private function VinInfoText(): string
    {
        $detected = $this->ReadAttributeString('DetectedVIN');
        if (trim($this->ReadPropertyString('VIN')) !== '') {
            return '';
        }
        return $detected !== ''
            ? 'Fahrzeug automatisch erkannt: VIN ' . $detected
            : 'Die VIN wird nach der Anmeldung automatisch aus dem BMW-Konto geholt.';
    }

    // ================================================================ intern: MQTT

    private function MqttConnect(): void
    {
        $gcid = $this->ReadAttributeString('GCID');
        $password = $this->ReadAttributeString('IdToken');
        if ($gcid === '' || $password === '') {
            $this->SendDebug('MQTT', 'Keine Zugangsdaten – bitte anmelden', 0);
            return;
        }
        if ($this->MqttConnected()) {
            return;   // ein zweites CONNECT auf derselben Verbindung beendet BMW sofort
        }
        $retryAt = (int) $this->GetBuffer('RetryAt');
        if ($retryAt > time()) {
            $this->SendDebug('MQTT', 'nächster Anmeldeversuch nach Fehlschlag ab ' . date('H:i:s', $retryAt), 0);
            return;   // die Verbindungsüberwachung versucht es danach erneut
        }
        $keepAlive = $this->ReadPropertyInteger('KeepAlive');
        $variable = $this->Str('MQTT') . "\x04" . "\xC2" . pack('n', $keepAlive);   // Level 4, User+Passwort+CleanSession
        $payload = $this->Str($gcid) . $this->Str($gcid) . $this->Str($password);
        $this->SetBuffer('ConnectSent', (string) time());
        $this->SendDebug('MQTT', 'CONNECT als ' . $gcid, 0);
        $this->SendPacket("\x10" . $this->RemainingLength(strlen($variable . $payload)) . $variable . $payload);
    }

    private function StreamTopic(): string
    {
        $vin = $this->EffectiveVIN();
        return $this->ReadAttributeString('GCID') . '/' . ($vin !== '' ? $vin : '+');
    }

    private function MqttSubscribe(): void
    {
        $topic = $this->StreamTopic();
        $this->SetBuffer('Topic', $topic);
        $payload = pack('n', 1) . $this->Str($topic) . "\x01";
        $this->SendDebug('MQTT', 'SUBSCRIBE ' . $topic, 0);
        $this->SendPacket("\x82" . $this->RemainingLength(strlen($payload)) . $payload);
    }

    private function HandlePacket(int $header, string $body): void
    {
        $type = $header >> 4;
        switch ($type) {
            case 2: // CONNACK
                $rc = strlen($body) >= 2 ? ord($body[1]) : 255;
                if ($rc === 0) {
                    $this->SendDebug('MQTT', 'Verbunden', 0);
                    $this->SetMqttState(true);
                    $this->SetBuffer('AuthFails', '0');
                    $this->SetBuffer('RetryStep', '0');
                    $this->SetBuffer('RetryAt', '0');
                    $this->SetStatusIfChanged(102);
                    $this->MqttSubscribe();
                    $this->ClearOutage();
                } else {
                    $this->SetMqttState(false);
                    $fails = (int) $this->GetBuffer('AuthFails') + 1;
                    $this->SetBuffer('AuthFails', (string) $fails);
                    $this->SendDebug('MQTT', 'Verbindung abgelehnt, Code ' . $rc, 0);
                    if (($rc === 4 || $rc === 5) && $fails <= 1) {
                        $this->RefreshTokens();   // Passwort abgelaufen? Einmal erneuern
                    } else {
                        $outage = $this->ReadOutage();
                        if (!($outage['refused'] ?? false)) {   // nur einmal je Störung melden
                            $this->LogMessage('BMW Data Stream: Stream lehnt die Verbindung ab (Code ' . $rc . '). Ist „CarData Streaming“ im BMW-Portal aktiviert?', KL_WARNING);
                        }
                        $this->MarkOutage('BMW lehnt die Stream-Verbindung ab', true, ['refused' => true]);
                        $this->SetStatusIfChanged(self::ST_STREAM_REFUSED);
                        $this->DelayNextConnect();
                    }
                }
                break;
            case 3: // PUBLISH
                $qos = ($header >> 1) & 0x03;
                if (strlen($body) < 2) {
                    return;
                }
                $len = unpack('n', substr($body, 0, 2))[1];
                $topic = substr($body, 2, $len);
                $pos = 2 + $len;
                if ($qos > 0) {
                    $packetID = substr($body, $pos, 2);
                    $pos += 2;
                    $this->SendPacket("\x40\x02" . $packetID);   // PUBACK
                }
                $this->HandleMessage($topic, substr($body, $pos));
                break;
            case 9: // SUBACK
                $granted = strlen($body) >= 3 ? ord($body[2]) : 0x80;
                $this->SendDebug('MQTT', $granted === 0x80 ? 'Abonnement abgelehnt – stimmt die VIN?' : 'Abonniert', 0);
                break;
            case 13: // PINGRESP
                break;
            default:
                $this->SendDebug('MQTT', 'Paket Typ ' . $type . ' ignoriert', 0);
        }
    }

    private function HandleMessage(string $topic, string $payload): void
    {
        $this->SendDebug('Daten ' . $topic, $payload, 0);
        $data = json_decode($payload, true);
        if (!is_array($data)) {
            return;
        }
        $vin = (string) ($data['vin'] ?? substr($topic, (int) strrpos($topic, '/') + 1));
        $ownVin = $this->EffectiveVIN();
        if ($ownVin !== '' && $vin !== '' && strcasecmp($vin, $ownVin) !== 0) {
            return;
        }
        $values = $data['data'] ?? [];
        if (is_array($values)) {
            $this->ProcessValues($values);
        }
    }

    /** Zerlegt den Puffer in vollständige MQTT-Pakete: [Header-Byte, Inhalt] */
    private function TakePacket(string &$buffer): ?array
    {
        $len = strlen($buffer);
        if ($len < 2) {
            return null;
        }
        $multiplier = 1;
        $remaining = 0;
        $i = 1;
        do {
            if ($i >= $len) {
                return null;   // Längenangabe noch unvollständig
            }
            $byte = ord($buffer[$i]);
            $remaining += ($byte & 0x7F) * $multiplier;
            $multiplier *= 128;
            $i++;
            if ($i > 5) {
                $this->SendDebug('MQTT', 'Ungültige Paketlänge – Puffer verworfen', 0);
                $buffer = '';
                return null;
            }
        } while (($byte & 0x80) !== 0);

        if ($len < $i + $remaining) {
            return null;       // Paket noch nicht vollständig
        }
        $packet = [ord($buffer[0]), substr($buffer, $i, $remaining)];
        $buffer = (string) substr($buffer, $i + $remaining);
        return $packet;
    }

    private function SendPacket(string $binary): void
    {
        if (!$this->ParentActive()) {
            return;
        }
        try {
            $this->SendDataToParent(json_encode([
                'DataID' => self::TX_SOCKET,
                'Buffer' => mb_convert_encoding($binary, 'UTF-8', 'ISO-8859-1')
            ]));
        } catch (Throwable $e) {
            $this->SendDebug('Socket', 'Senden fehlgeschlagen: ' . $e->getMessage(), 0);
        }
    }

    private function Str(string $s): string
    {
        return pack('n', strlen($s)) . $s;
    }

    private function RemainingLength(int $length): string
    {
        $out = '';
        do {
            $byte = $length % 128;
            $length = intdiv($length, 128);
            if ($length > 0) {
                $byte |= 0x80;
            }
            $out .= chr($byte);
        } while ($length > 0);
        return $out;
    }

    /** Nach einem fehlgeschlagenen Anmeldeversuch länger warten: 30 s, 60 s, 2 min, dann alle 5 min */
    private function DelayNextConnect(): void
    {
        $step = min((int) $this->GetBuffer('RetryStep'), count(self::RETRY_DELAYS) - 1);
        $delay = self::RETRY_DELAYS[$step];
        $this->SetBuffer('RetryStep', (string) ($step + 1));
        $this->SetBuffer('RetryAt', (string) (time() + $delay));
        $this->SendDebug('MQTT', 'Anmeldung fehlgeschlagen – nächster Versuch in ' . $delay . ' s', 0);
    }

    private function SetMqttState(bool $connected): void
    {
        $this->SetBuffer('MqttConnected', $connected ? '1' : '0');
        $this->SetBuffer('ConnectSent', '0');
        $this->UpdateConnection();
    }

    // ================================================================ intern: Verbindungsstatus und Störungsmeldungen

    /** Darstellung der Variable „Verbindung“: Wertanzeige mit Intervallen (Klartext, ohne Profil) */
    private function ConnectionPresentation(): array
    {
        $states = [
            self::CONN_CONNECTED  => ['Verbunden', null],
            self::CONN_CONNECTING => ['Verbindet …', null],
            self::CONN_DOWN       => ['Unterbrochen', 0xE53935],
            self::CONN_LOGIN      => ['Anmeldung nötig', 0xFB8C00]
        ];
        $intervals = [];
        foreach ($states as $value => [$text, $color]) {
            $interval = [
                'IntervalMinValue' => $value,
                'IntervalMaxValue' => $value,
                'ConstantActive'   => true,
                'ConstantValue'    => $text,
                'ConversionFactor' => 1,
                'PrefixActive'     => false,
                'SuffixActive'     => false,
                'DigitsActive'     => false,
                'IconActive'       => false,
                'ColorActive'      => $color !== null
            ];
            if ($color !== null) {
                $interval['ColorValue'] = $color;
            }
            $intervals[] = $interval;
        }
        return [
            'PRESENTATION'     => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
            'INTERVALS_ACTIVE' => true,
            'INTERVALS'        => json_encode($intervals)
        ];
    }

    /** Variable „Verbindung“ auf den aktuellen Stand bringen */
    private function UpdateConnection(): void
    {
        $connID = (int) @$this->GetIDForIdent('Connection');
        if ($connID <= 0) {
            return;
        }
        if ($this->ReadAttributeString('RefreshToken') === '') {
            $state = self::CONN_LOGIN;
        } elseif ($this->MqttConnected()) {
            $state = self::CONN_CONNECTED;
        } elseif ($this->ReadOutage() !== []) {
            $state = self::CONN_DOWN;
        } else {
            $state = self::CONN_CONNECTING;
        }
        if (GetValue($connID) !== $state) {
            SetValue($connID, $state);
        }
    }

    private function ReadOutage(): array
    {
        $outage = json_decode($this->ReadAttributeString('Outage'), true);
        return is_array($outage) ? $outage : [];
    }

    private function OutageWarned(): bool
    {
        return (bool) ($this->ReadOutage()['warned'] ?? false);
    }

    /**
     * Störung merken (Attribut, übersteht einen Neustart).
     * $logged = es steht bereits eine rote/orange Meldung im Log (vom Modul oder vom Client Socket) → später grün melden.
     */
    private function MarkOutage(string $reason, bool $logged, array $extra = []): void
    {
        $outage = $this->ReadOutage();
        if ($outage === []) {
            $outage = ['since' => time(), 'reason' => $reason, 'logged' => false, 'warned' => false];
            $this->SendDebug('Störung', $reason, 0);
        }
        $outage['logged'] = ($outage['logged'] ?? false) || $logged;
        $outage = array_merge($outage, $extra);
        $this->WriteAttributeString('Outage', json_encode($outage));
        $this->UpdateConnection();
    }

    /** Stream steht wieder: offene Störung erledigen, grüne Meldung nur nach vorheriger Warnung/Fehlermeldung */
    private function ClearOutage(): void
    {
        $outage = $this->ReadOutage();
        if ($outage === []) {
            return;
        }
        $this->WriteAttributeString('Outage', '');
        if (($outage['logged'] ?? false) || ($outage['warned'] ?? false)) {
            $since = (int) ($outage['since'] ?? time());
            $this->LogResolved('BMW Data Stream: Stream wieder verbunden – alles läuft wieder (unterbrochen seit '
                . $this->SinceText($since) . ', ' . $this->DurationText(time() - $since) . ')');
        }
        $this->SendDebug('Störung', 'erledigt', 0);
        $this->UpdateConnection();
    }

    /**
     * „Alles wieder in Ordnung“-Meldung. $this->LogMessage kennt nur KL_MESSAGE/NOTIFY/WARNING/ERROR/DEBUG –
     * KL_SUCCESS (grün) löst „Unsupported message type“ aus und bricht die laufende Verarbeitung ab.
     * KL_MESSAGE erscheint nicht im Meldungsfenster der Konsole (nur in der Logdatei) → KL_NOTIFY (lila,
     * wie „Verbindung hergestellt“ von Connect Control).
     */
    private function LogResolved(string $text): void
    {
        $this->LogMessage($text, KL_NOTIFY);
    }

    /** Läuft im Verbindungs-Timer: dauert die Störung länger als 10 Minuten, einmal orange melden und Status setzen */
    private function CheckOutageDuration(): void
    {
        $outage = $this->ReadOutage();
        if ($outage === [] || ($outage['warned'] ?? false) || $this->MqttConnected()) {
            return;
        }
        $since = (int) ($outage['since'] ?? time());
        if (time() - $since < self::OUTAGE_WARN_AFTER) {
            return;
        }
        $outage['warned'] = true;
        $this->WriteAttributeString('Outage', json_encode($outage));
        $this->LogMessage('BMW Data Stream: Verbindung zum BMW-Stream seit ' . $this->SinceText($since)
            . ' unterbrochen (' . ($outage['reason'] ?? '') . ') – das Modul versucht es weiter.', KL_WARNING);
        $this->SetStatusIfChanged(self::ST_STREAM_DOWN);
    }

    /** Warnung zur Anmeldung merken bzw. nach erfolgreicher Anmeldung grün melden */
    private function SetLoginAlarm(string $reason): void
    {
        $this->WriteAttributeString('LoginAlarm', $reason);
    }

    private function ClearLoginAlarm(): bool
    {
        if ($this->ReadAttributeString('LoginAlarm') === '') {
            return false;
        }
        $this->WriteAttributeString('LoginAlarm', '');
        $this->LogResolved('BMW Data Stream: Anmeldung bei BMW wieder gültig – alles läuft wieder.');
        return true;
    }

    private function SinceText(int $since): string
    {
        return date('d.m.Y', $since) === date('d.m.Y') ? date('H:i', $since) . ' Uhr' : date('d.m. H:i', $since) . ' Uhr';
    }

    private function DurationText(int $seconds): string
    {
        if ($seconds < 60) {
            return 'unter 1 Min.';
        }
        if ($seconds < 3600) {
            return intdiv($seconds, 60) . ' Min.';
        }
        return intdiv($seconds, 3600) . ' Std. ' . intdiv($seconds % 3600, 60) . ' Min.';
    }

    /** Versionszeile für das Formular aus der installierten library.json */
    private function VersionText(): string
    {
        $library = json_decode((string) @file_get_contents(__DIR__ . '/../library.json'), true);
        if (!is_array($library)) {
            return '';
        }
        return 'Modul ' . ($library['version'] ?? '?') . ' (Build ' . ($library['build'] ?? '?') . ')'
            . (!empty($library['date']) ? ' vom ' . date('d.m.Y', (int) $library['date']) : '');
    }

    private function MqttConnected(): bool
    {
        return $this->GetBuffer('MqttConnected') === '1';
    }

    // ================================================================ intern: Werte → Variablen

    /** Verarbeitet {Schlüssel: {value, unit, timestamp}} und gibt die Anzahl verarbeiteter Werte zurück. */
    /** $fetchedAt = Zeitpunkt der API-Abfrage (null = Stream oder gemerkte Werte) */
    private function ProcessValues(array $values, bool $live = true, ?int $fetchedAt = null): int
    {
        $create = $this->ReadPropertyBoolean('CreateVariables');
        $showTime = $this->ReadPropertyBoolean('ShowValueTime');
        $known = json_decode($this->ReadAttributeString('Descriptors'), true) ?: [];
        $knownChanged = false;
        $created = false;
        $hidden = $this->HiddenDescriptors();
        $count = 0;
        $seen = json_decode($this->GetBuffer('Seen'), true) ?: [];

        foreach ($values as $descriptor => $entry) {
            $descriptor = (string) $descriptor;
            if (!is_array($entry) || !array_key_exists('value', $entry)) {
                continue;
            }
            $value = $entry['value'];
            if ($value === null) {
                continue;
            }
            $unit = isset($entry['unit']) ? (string) $entry['unit'] : null;
            $ident = BMWCarDataDescriptors::Ident($descriptor);

            if (isset($hidden[$descriptor]) && !$this->IsArchived($this->VarID($ident))) {
                $this->StashValue($descriptor, $value, $unit);   // aktuell halten, falls wieder angezeigt
                continue;   // vom Benutzer abgewählt
            }
            if (!in_array($descriptor, $known, true)) {
                $known[] = $descriptor;
                $knownChanged = true;
            }

            $varID = $this->VarID($ident);
            if (!$varID) {
                if (!$create) {
                    continue;
                }
                $this->CreateValueVariable($ident, $descriptor, $value, $unit);
                $created = true;
            }
            if ($live) {
                $seen[$descriptor] = time();
                $this->CheckFetchEvents($descriptor, $value);
            }
            $this->RememberMeta($descriptor, $unit, $value);
            $this->WriteValue($ident, $value, $descriptor);
            if (is_int($value) || is_float($value)) {
                $this->EnsureFloatPresentation($descriptor, $ident, $unit, $value);
            }
            $count++;

            if ($showTime && isset($entry['timestamp'])) {
                $ts = strtotime((string) $entry['timestamp']);
                if ($ts !== false && $this->IsMeasuredTime($descriptor, $ts, $fetchedAt)) {
                    $tIdent = $ident . '_T';
                    if (!$this->VarID($tIdent)) {
                        $tName = BMWCarDataDescriptors::Name($descriptor, $this->ReadPropertyBoolean('Translate')) . ' (Zeitpunkt)';
                        $this->CreateVar($tIdent, $tName, VARIABLETYPE_INTEGER, '~UnixTimestamp', $descriptor);
                        $this->RememberAutoName($tIdent, $tName);
                        $created = true;
                    }
                    $tID = $this->VarID($tIdent);
                    if (GetValue($tID) !== $ts) {
                        SetValue($tID, $ts);
                    }
                }
            }
        }

        if ($knownChanged) {
            $this->WriteAttributeString('Descriptors', json_encode($known));   // erscheinen damit auch in „Werte auswählen“
        }
        if ($created) {
            $this->SortValueVariables();
        }
        if ($count > 0 && $live) {
            $this->SetValue('LastMessage', time());
            $this->SetBuffer('Seen', json_encode($seen));
        }
        return $count;
    }

    /**
     * Ist der Zeitstempel von BMW eine echte Messzeit? Berechnete Werte (z. B. Prognosen) stempelt BMW bei der
     * API-Abfrage mit der Abfragezeit – der Zeitpunkt sagt dann nichts über das Alter der Daten.
     * Einmal so beobachtet: diesmal keinen Zeitpunkt schreiben (das Auto könnte gerade auch wirklich gemessen haben).
     * Mehrfach so beobachtet: Wert gilt als berechnet, die Zeitpunkt-Variable wird entfernt (außer sie wird archiviert).
     */
    private function IsMeasuredTime(string $descriptor, int $ts, ?int $fetchedAt): bool
    {
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        $hits = (int) ($meta[$descriptor]['calc'] ?? 0);
        if ($fetchedAt !== null) {
            $new = $ts >= $fetchedAt - self::CALC_WINDOW ? $hits + 1 : 0;
            if ($new !== $hits) {
                $meta[$descriptor]['calc'] = $new;
                $this->WriteAttributeString('Meta', json_encode($meta));
                $hits = $new;
                if ($hits >= self::CALC_CONFIRM) {
                    $this->SendDebug('Zeitpunkt', $descriptor . ': von BMW berechnet – kein Zeitpunkt', 0);
                    $this->RemoveTimeVariable($descriptor);
                }
            }
            if ($ts >= $fetchedAt - self::CALC_WINDOW) {
                return false;
            }
        }
        return $hits < self::CALC_CONFIRM;
    }

    /** Zeitpunkt-Variablen entfernen: alle, wenn „Zeitpunkt anlegen“ aus ist, sonst die der berechneten Werte */
    private function RemoveTimeVariables(): void
    {
        $showTime = $this->ReadPropertyBoolean('ShowValueTime');
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        foreach ((array) json_decode($this->ReadAttributeString('Descriptors'), true) as $descriptor) {
            if (!$showTime || (int) ($meta[$descriptor]['calc'] ?? 0) >= self::CALC_CONFIRM) {
                $this->RemoveTimeVariable((string) $descriptor);
            }
        }
    }

    private function RemoveTimeVariable(string $descriptor): void
    {
        $tIdent = BMWCarDataDescriptors::Ident($descriptor) . '_T';
        $tID = $this->VarID($tIdent);
        if ($tID && !$this->IsArchived($tID)) {
            $this->DeleteVar($tIdent);
        }
    }

    /**
     * Sortiert die Wert-Variablen nach Gruppen (Batterie & Laden, Reichweite, Fahrzeug, Position, Türen, …).
     * Innerhalb einer Gruppe: wichtige Werte zuerst, danach alphabetisch. Zeitpunkt-Variablen direkt unter ihrem Wert.
     */
    private function SortValueVariables(): void
    {
        if (!$this->ReadPropertyBoolean('SortVariables')) {
            return;
        }
        $known = json_decode($this->ReadAttributeString('Descriptors'), true) ?: [];
        $groups = array_fill_keys(array_keys(BMWCarDataDescriptors::GROUPS), []);
        foreach ($known as $descriptor) {
            $varID = $this->VarID(BMWCarDataDescriptors::Ident($descriptor));
            if (!$varID) {
                continue;
            }
            $groups[BMWCarDataDescriptors::Group($descriptor)][] = [
                'id'   => $varID,
                'rank' => BMWCarDataDescriptors::Rank($descriptor),
                'name' => IPS_GetName($varID),
                'time' => $this->VarID(BMWCarDataDescriptors::Ident($descriptor) . '_T')
            ];
        }
        $groupIndex = 0;
        foreach ($groups as $entries) {
            $groupIndex++;
            usort($entries, function (array $a, array $b): int {
                if ($a['rank'] !== null || $b['rank'] !== null) {
                    if ($a['rank'] === null) {
                        return 1;
                    }
                    if ($b['rank'] === null) {
                        return -1;
                    }
                    return $a['rank'] <=> $b['rank'];
                }
                return strnatcasecmp($a['name'], $b['name']);
            });
            $position = $this->ReadPropertyBoolean('GroupFolders') ? 0 : $groupIndex * 1000;
            foreach ($entries as $entry) {
                $position += 2;
                $this->SetPositionIfChanged($entry['id'], $position);
                if ($entry['time']) {
                    $this->SetPositionIfChanged((int) $entry['time'], $position + 1);
                }
            }
        }
    }

    /**
     * Abgewählte Datenpunkte als Set [Schlüssel => true] – aus der Liste „Werte auswählen“.
     * Zuordnung immer über den BMW-Schlüssel, nie über die Zeilennummer. Was in der gespeicherten Liste fehlt
     * (neue Werte, Liste noch nie gespeichert), gilt als angezeigt.
     */
    private function HiddenDescriptors(): array
    {
        $hidden = [];
        $listed = [];
        foreach ((array) json_decode($this->ReadPropertyString('ValueSelection'), true) as $row) {
            if (!is_array($row) || !isset($row['Descriptor'])) {
                continue;
            }
            $descriptor = (string) $row['Descriptor'];
            $listed[$descriptor] = true;
            if (empty($row['Show'])) {
                $hidden[$descriptor] = true;
            }
        }
        // Build 7 hat die Auswahl im Attribut gespeichert – gilt nur, solange die Liste den Wert nicht enthält
        $old = $this->ReadAttributeString('HiddenValues');
        if ($old !== '' && $old !== '[]') {
            foreach ((array) json_decode($old, true) as $descriptor) {
                if (!isset($listed[(string) $descriptor])) {
                    $hidden[(string) $descriptor] = true;
                }
            }
        }
        return $hidden;
    }

    /** Reihenfolge der Auswahlliste: Thema, dann wichtige Werte zuerst, dann Schlüssel (unabhängig von Variablennamen) */
    private function SortedDescriptors(array $descriptors): array
    {
        $groupOrder = array_flip(array_keys(BMWCarDataDescriptors::GROUPS));
        usort($descriptors, function (string $a, string $b) use ($groupOrder): int {
            $ka = [$groupOrder[BMWCarDataDescriptors::Group($a)], BMWCarDataDescriptors::Rank($a) ?? 100000, $a];
            $kb = [$groupOrder[BMWCarDataDescriptors::Group($b)], BMWCarDataDescriptors::Rank($b) ?? 100000, $b];
            return $ka <=> $kb;
        });
        return $descriptors;
    }

    /** Letzten Wert eines ausgeblendeten Datenpunkts merken (nur schreiben, wenn er sich ändert) */
    private function StashValue(string $descriptor, $value, ?string $unit): void
    {
        if (is_array($value) || (is_string($value) && strlen($value) > 500)) {
            return;
        }
        $stash = json_decode($this->ReadAttributeString('Stash'), true) ?: [];
        $entry = ['v' => $value, 'u' => $unit ?? ($stash[$descriptor]['u'] ?? null)];
        if (($stash[$descriptor] ?? null) !== $entry) {
            $stash[$descriptor] = $entry;
            $this->WriteAttributeString('Stash', json_encode($stash));
        }
    }

    /** Rohwert einer vorhandenen Variable (vor dem Löschen merken) */
    private function RawValueOf(string $descriptor, int $varID)
    {
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        if (isset($meta[$descriptor]['r'])) {
            return $meta[$descriptor]['r'];
        }
        if (isset($meta[$descriptor]['v'])) {
            return $meta[$descriptor]['v'];
        }
        $value = GetValue($varID);
        if (is_float($value) && ($meta[$descriptor]['n'] ?? '') === 'i') {
            $value = (int) round($value);
        }
        return $value;
    }

    /** Wieder angehakte Werte sofort mit dem zuletzt bekannten Wert anlegen */
    private function RestoreShownVariables(): void
    {
        $stash = json_decode($this->ReadAttributeString('Stash'), true) ?: [];
        $hidden = $this->HiddenDescriptors();
        $restore = [];
        foreach ($stash as $descriptor => $entry) {
            if (isset($hidden[$descriptor])) {
                continue;
            }
            if (!$this->VarID(BMWCarDataDescriptors::Ident($descriptor))) {
                $restore[$descriptor] = ['value' => $entry['v'], 'unit' => $entry['u'] ?? null];
            }
            unset($stash[$descriptor]);
        }
        $this->WriteAttributeString('Stash', json_encode($stash));
        if (count($restore) > 0) {
            $this->SendDebug('Auswahl', count($restore) . ' Werte wieder angezeigt', 0);
            $this->ProcessValues($restore, false);
        }

        // Angehakte Werte ohne Variable und ohne gemerkten Wert (z. B. aus Build 7 gelöscht): einmal pro Tag über die API holen
        if (!$this->ReadPropertyBoolean('CreateVariables') || $this->ReadAttributeString('RefreshToken') === '') {
            return;
        }
        $tried = json_decode($this->ReadAttributeString('ApiTried'), true) ?: [];
        $today = date('Y-m-d');
        $missing = [];
        foreach ((array) json_decode($this->ReadAttributeString('Descriptors'), true) as $descriptor) {
            if (isset($hidden[$descriptor]) || ($tried[$descriptor] ?? '') === $today
                || $this->VarID(BMWCarDataDescriptors::Ident($descriptor))) {
                continue;
            }
            $missing[] = $descriptor;
        }
        if (count($missing) === 0) {
            return;
        }
        foreach ($missing as $descriptor) {
            $tried[$descriptor] = $today;
        }
        $this->WriteAttributeString('ApiTried', json_encode(array_filter($tried, fn($d) => $d === $today)));
        $this->FetchDescriptors($missing);
    }

    /** Bestimmte Werte einmalig über die API holen (temporärer Container, 3 API-Abrufe) */
    private function FetchDescriptors(array $descriptors): int
    {
        $vin = $this->EffectiveVIN();
        if ($vin === '' || $this->ApiCallsLeft() < 3 || !$this->EnsureAccessToken()) {
            return 0;
        }
        $this->SendDebug('API', 'hole ' . count($descriptors) . ' fehlende Werte', 0);
        [$code, $data] = $this->ApiRequest('POST', '/customers/containers', [
            'name'                 => self::CONTAINER_NAME . ' (Nachladen)',
            'purpose'              => 'Symcon',
            'technicalDescriptors' => array_values($descriptors)
        ]);
        $containerID = is_array($data) ? (string) ($data['containerId'] ?? '') : '';
        if ($containerID === '') {
            $this->SendDebug('API', 'Container nicht angelegt (HTTP ' . $code . ')', 0);
            return 0;
        }
        $fetchedAt = time();
        [$code, $data] = $this->ApiRequest('GET', '/customers/vehicles/' . rawurlencode($vin) . '/telematicData?containerId=' . rawurlencode($containerID));
        $this->ApiRequest('DELETE', '/customers/containers/' . rawurlencode($containerID));
        $values = is_array($data) ? ($data['telematicData'] ?? ($data['data'] ?? [])) : [];
        $count = is_array($values) ? $this->ProcessValues($values, false, $fetchedAt) : 0;
        $this->SendDebug('API', $count . ' Werte nachgeladen', 0);
        return $count;
    }

    /** Variablen abgewählter Werte entfernen */
    private function RemoveHiddenVariables(): void
    {
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        foreach (array_keys($this->HiddenDescriptors()) as $descriptor) {
            $ident = BMWCarDataDescriptors::Ident($descriptor);
            $varID = $this->VarID($ident);
            if ($this->IsArchived($varID)) {
                continue;   // archivierte Variable nie löschen – sonst wären die aufgezeichneten Daten weg
            }
            if ($varID) {
                $this->StashValue($descriptor, $this->RawValueOf($descriptor, $varID), $meta[$descriptor]['u'] ?? null);
            }
            $this->DeleteVar($ident);
            if (!$this->IsArchived($this->VarID($ident . '_T'))) {
                $this->DeleteVar($ident . '_T');
            }
        }
    }

    /** Zeilen für die Auswahlliste: alle bisher empfangenen Werte, nach Thema sortiert. $force setzt alle Häkchen. */
    private function BuildValueRows(?bool $force): array
    {
        $hidden = $this->HiddenDescriptors();
        $known = json_decode($this->ReadAttributeString('Descriptors'), true) ?: [];
        // auch abgewählte Werte aufführen, falls sie (noch) nicht in der Liste der empfangenen stehen
        $known = array_values(array_unique(array_merge($known, array_keys($hidden))));
        $rows = [];
        $seen = json_decode($this->GetBuffer('Seen'), true) ?: [];
        foreach ($this->SortedDescriptors($known) as $descriptor) {
            $group = BMWCarDataDescriptors::Group($descriptor);
            $varID = $this->VarID(BMWCarDataDescriptors::Ident($descriptor));
            $archived = $this->IsArchived($varID);
            $rows[] = [
                'Show'       => $force ?? !isset($hidden[$descriptor]),
                'Group'      => BMWCarDataDescriptors::GROUPS[$group],
                'Name'       => $varID ? IPS_GetName($varID) : BMWCarDataDescriptors::Name($descriptor),
                'Value'      => $varID ? GetValueFormatted($varID) : '–',
                'Seen'       => isset($seen[$descriptor]) ? date('d.m. H:i', (int) $seen[$descriptor]) : '–',
                'Archive'    => !$archived ? '' : (isset($hidden[$descriptor]) ? 'archiviert – bleibt erhalten' : 'archiviert'),
                'Descriptor' => $descriptor
            ];
        }
        return $rows;
    }

    /** Wird die Variable archiviert? Nur lesen – die Archivierung gehört dem Benutzer. */
    private function IsArchived(int $varID): bool
    {
        if ($varID <= 0) {
            return false;
        }
        $archives = IPS_GetInstanceListByModuleID(self::ARCHIVE_CONTROL);
        return count($archives) > 0 && (bool) @AC_GetLoggingStatus($archives[0], $varID);
    }

    private function SetPositionIfChanged(int $objectID, int $position): void
    {
        if ((IPS_GetObject($objectID)['ObjectPosition'] ?? -1) !== $position) {
            IPS_SetPosition($objectID, $position);
        }
    }

    private function CreateValueVariable(string $ident, string $descriptor, $value, ?string $unit): void
    {
        $translate = $this->ReadPropertyBoolean('Translate');
        $name = BMWCarDataDescriptors::Name($descriptor, $translate);
        if (is_bool($value)) {
            $this->CreateVar($ident, $name, VARIABLETYPE_BOOLEAN, $this->BoolPresentation($descriptor), $descriptor);
        } elseif (is_int($value) || is_float($value) || (is_string($value) && is_numeric($value))) {
            $number = is_string($value) ? $value + 0 : $value;
            $this->CreateVar($ident, $name, VARIABLETYPE_FLOAT, $this->FloatPresentation($descriptor, $unit, $number), $descriptor);
        } else {
            $this->CreateVar($ident, $name, VARIABLETYPE_STRING, '', $descriptor);
        }
        $this->RememberAutoName($ident, $name);
        $this->SendDebug('Variable', 'neu: ' . $name . ' (' . $descriptor . ')', 0);
    }

    private function BoolPresentation(string $descriptor)
    {
        return $this->ReadPropertyBoolean('Translate') ? BMWCarDataDescriptors::BoolPresentation($descriptor) : '~Switch';
    }

    private function FloatPresentation(string $descriptor, ?string $unit, $number): array
    {
        $suffix = $this->ReadPropertyBoolean('Translate')
            ? BMWCarDataDescriptors::Suffix($unit)
            : (($unit ?? '') !== '' ? ' ' . $unit : '');
        $digits = BMWCarDataDescriptors::Digits($descriptor, $number);
        if ($this->IsPressureInBar($unit)) {
            $suffix = ' bar';
            $digits = 1;
        }
        return [
            'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
            'SUFFIX'       => $suffix,
            'DIGITS'       => $digits
        ];
    }

    /** Darstellung einer Zahlen-Variable aktualisieren, wenn sie nicht mehr passt (z. B. kPa → bar) */
    private function EnsureFloatPresentation(string $descriptor, string $ident, ?string $unit, $sample): void
    {
        $varID = $this->VarID($ident);
        if (!$varID || IPS_GetVariable($varID)['VariableType'] !== VARIABLETYPE_FLOAT) {
            return;
        }
        // Einmal mit Nachkommastellen gesehen → Nachkommastellen behalten (sonst springt die Darstellung hin und her)
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        if (!empty($meta[$descriptor]['nf'])) {
            $sample = 1.5;
        }
        $this->MaintainPresentation($ident, $descriptor, $this->FloatPresentation($descriptor, $unit, $sample));
    }

    /** Reifendruck: BMW liefert kPa, angezeigt wird bar (bei „Namen und Werte auf Deutsch“) */
    private function IsPressureInBar(?string $unit): bool
    {
        return $this->ReadPropertyBoolean('Translate') && strtolower((string) $unit) === 'kpa';
    }

    /** Merkt sich Einheit und Rohwert (Text) je Datenpunkt, damit Übersetzung an/aus sofort wirkt */
    private function RememberMeta(string $descriptor, ?string $unit, $value): void
    {
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        $entry = $meta[$descriptor] ?? [];
        $new = $entry;
        if ($unit !== null && $unit !== '') {
            $new['u'] = $unit;
        }
        if (is_string($value) && !is_numeric($value) && strlen($value) <= 200) {
            $new['r'] = $value;
        }
        if (strtolower((string) ($new['u'] ?? '')) === 'kpa' && is_numeric($value)) {
            $new['v'] = $value + 0;   // Rohwert in kPa, damit Umschalten bar/kPa sofort wirkt
        }
        $new['n'] = is_int($value) ? 'i' : (is_float($value) ? 'f' : ($new['n'] ?? ''));
        if (is_float($value) && floor($value) != $value) {
            $new['nf'] = true;   // hat Nachkommastellen
        }
        if ($new !== $entry) {
            $meta[$descriptor] = $new;
            $this->WriteAttributeString('Meta', json_encode($meta));
        }
    }

    private function RememberAutoName(string $ident, string $name): void
    {
        $auto = json_decode($this->ReadAttributeString('AutoNames'), true) ?: [];
        if (($auto[$ident] ?? null) !== $name) {
            $auto[$ident] = $name;
            $this->WriteAttributeString('AutoNames', json_encode($auto));
        }
    }

    /**
     * Wendet „Namen und Werte auf Deutsch“ auf alle vorhandenen Variablen an:
     * Namen (nur wenn vom Benutzer nicht umbenannt), Ja/Nein-Beschriftungen, Einheiten und Textwerte.
     */
    private function ApplyTranslation(): void
    {
        $translate = $this->ReadPropertyBoolean('Translate');
        $known = json_decode($this->ReadAttributeString('Descriptors'), true) ?: [];
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        $auto = json_decode($this->ReadAttributeString('AutoNames'), true) ?: [];
        foreach ($known as $descriptor) {
            $ident = BMWCarDataDescriptors::Ident($descriptor);
            $varID = $this->VarID($ident);
            if (!$varID) {
                continue;
            }
            // Name
            $wanted = BMWCarDataDescriptors::Name($descriptor, $translate);
            $current = IPS_GetName($varID);
            $autoNames = array_filter([$auto[$ident] ?? null, BMWCarDataDescriptors::Name($descriptor, false), BMWCarDataDescriptors::Name($descriptor, true)]);
            if ($current !== $wanted && in_array($current, $autoNames, true)) {
                IPS_SetName($varID, $wanted);
            }
            if (in_array($current, $autoNames, true) || $current === $wanted) {
                $this->RememberAutoName($ident, $wanted);
            }
            $timeID = $this->VarID($ident . '_T');
            if ($timeID) {
                $tCurrent = IPS_GetName($timeID);
                $tWanted = $wanted . ' (Zeitpunkt)';
                $tAuto = array_map(fn($n) => $n . ' (Zeitpunkt)', $autoNames);
                if ($tCurrent !== $tWanted && (in_array($tCurrent, $tAuto, true) || $tCurrent === ($auto[$ident . '_T'] ?? null))) {
                    IPS_SetName($timeID, $tWanted);
                    $this->RememberAutoName($ident . '_T', $tWanted);
                }
            }
            // Darstellung / Wert
            $type = IPS_GetVariable($varID)['VariableType'];
            if ($type === VARIABLETYPE_BOOLEAN) {
                $this->MaintainPresentation($ident, $descriptor, $this->BoolPresentation($descriptor));
            } elseif ($type === VARIABLETYPE_FLOAT && in_array($meta[$descriptor]['n'] ?? '', ['i', 'f'], true)) {
                // nur wenn Zahlentyp bekannt ist – sonst bleibt die Darstellung bis zum nächsten Wert unverändert
                $sample = $meta[$descriptor]['n'] === 'i' ? 1 : 1.5;
                $this->EnsureFloatPresentation($descriptor, $ident, $meta[$descriptor]['u'] ?? null, $sample);
                if (isset($meta[$descriptor]['v'])) {
                    $this->WriteValue($ident, $meta[$descriptor]['v'], $descriptor);
                }
            } elseif ($type === VARIABLETYPE_STRING) {
                $raw = $meta[$descriptor]['r'] ?? null;
                if ($raw === null && isset(BMWCarDataDescriptors::VALUES[(string) GetValue($varID)])) {
                    $raw = (string) GetValue($varID);   // Variable aus älterer Version mit Rohwert
                    $this->RememberMeta($descriptor, null, $raw);
                }
                if ($raw !== null) {
                    $this->WriteValue($ident, $raw, $descriptor);
                }
            }
        }
    }

    private function WriteValue(string $ident, $value, string $descriptor = ''): void
    {
        $varID = $this->VarID($ident);
        if (!$varID) {
            return;
        }
        $type = IPS_GetVariable($varID)['VariableType'];
        switch ($type) {
            case VARIABLETYPE_BOOLEAN:
                if (is_string($value)) {
                    $value = in_array(strtolower($value), ['true', '1', 'on', 'yes'], true);
                }
                $new = (bool) $value;
                break;
            case VARIABLETYPE_INTEGER:
                $new = (int) $value;
                break;
            case VARIABLETYPE_FLOAT:
                if (!is_numeric($value) && !is_bool($value)) {
                    $this->SendDebug('Variable', $ident . ': Wert passt nicht zum Typ (' . json_encode($value) . ')', 0);
                    return;
                }
                $new = (float) $value;
                if ($descriptor !== '') {
                    $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
                    if ($this->IsPressureInBar($meta[$descriptor]['u'] ?? null)) {
                        $new = round($new / 100, 2);
                    }
                }
                break;
            default:
                if (is_array($value)) {
                    $new = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                } elseif (is_bool($value)) {
                    $new = $value ? 'true' : 'false';
                } else {
                    $new = (string) $value;
                    if ($this->ReadPropertyBoolean('Translate')) {
                        $new = BMWCarDataDescriptors::TranslateValue($new);
                    }
                }
        }
        if (GetValue($varID) !== $new) {
            SetValue($varID, $new);
        }
    }

    // ================================================================ intern: Themen-Ordner (Dummy-Instanzen)

    /** ID einer Wert-Variable – direkt unter der Instanz oder in einem Themen-Ordner. 0 = nicht vorhanden */
    private function VarID(string $ident): int
    {
        $id = @IPS_GetObjectIDByIdent($ident, $this->InstanceID);
        if ($id) {
            return (int) $id;
        }
        foreach ($this->GroupFolderIDs() as $folderID) {
            $id = @IPS_GetObjectIDByIdent($ident, $folderID);
            if ($id) {
                return (int) $id;
            }
        }
        return 0;
    }

    /** Vorhandene Themen-Ordner: [Gruppe => ObjektID] */
    private function GroupFolderIDs(): array
    {
        $folders = [];
        foreach (array_keys(BMWCarDataDescriptors::GROUPS) as $group) {
            $id = @IPS_GetObjectIDByIdent('G_' . $group, $this->InstanceID);
            if ($id) {
                $folders[$group] = (int) $id;
            }
        }
        return $folders;
    }

    /** Ziel-Elternobjekt für einen Datenpunkt; legt den Themen-Ordner bei Bedarf an */
    private function ParentFor(string $descriptor): int
    {
        if (!$this->ReadPropertyBoolean('GroupFolders')) {
            return $this->InstanceID;
        }
        $group = BMWCarDataDescriptors::Group($descriptor);
        $id = @IPS_GetObjectIDByIdent('G_' . $group, $this->InstanceID);
        if ($id) {
            return (int) $id;
        }
        $id = IPS_CreateInstance($this->DummyModuleID());
        IPS_SetParent($id, $this->InstanceID);
        IPS_SetIdent($id, 'G_' . $group);
        IPS_SetName($id, BMWCarDataDescriptors::GROUPS[$group]);
        IPS_SetPosition($id, 1000 * (array_search($group, array_keys(BMWCarDataDescriptors::GROUPS), true) + 1));
        $this->SendDebug('Ordner', 'angelegt: ' . BMWCarDataDescriptors::GROUPS[$group], 0);
        return $id;
    }

    private function DummyModuleID(): string
    {
        foreach (IPS_GetModuleList() as $guid) {
            if ((IPS_GetModule($guid)['ModuleName'] ?? '') === 'Dummy Module') {
                return $guid;
            }
        }
        return '{485D0419-BE97-4548-AA9C-C083EB82E61E}';
    }

    /**
     * Wert-Variable anlegen: immer über RegisterVariable* direkt unter der Instanz (Darstellung auf Modul-Ebene,
     * die eigene Darstellung des Benutzers bleibt unberührt), danach in den Themen-Ordner verschieben.
     */
    private function CreateVar(string $ident, string $name, int $type, $presentation, string $descriptor): int
    {
        $this->RegisterByType($ident, $name, $type, $presentation);
        $id = $this->VarID($ident);
        $this->RememberPresentation($descriptor, $ident, $presentation);
        $parent = $this->ParentFor($descriptor);
        if ($id && $parent !== $this->InstanceID) {
            IPS_SetParent($id, $parent);   // ID, Archiv und Verknüpfungen bleiben erhalten
        }
        return $id;
    }

    /** Profil (String, z. B. ~Switch) oder Darstellung (Array) über RegisterVariable* setzen */
    private function RegisterByType(string $ident, string $name, int $type, $presentation): void
    {
        switch ($type) {
            case VARIABLETYPE_BOOLEAN:
                $this->RegisterVariableBoolean($ident, $name, $presentation, 9000);
                break;
            case VARIABLETYPE_INTEGER:
                $this->RegisterVariableInteger($ident, $name, $presentation, 9000);
                break;
            case VARIABLETYPE_FLOAT:
                $this->RegisterVariableFloat($ident, $name, $presentation, 9000);
                break;
            default:
                $this->RegisterVariableString($ident, $name, $presentation, 9000);
        }
    }

    /**
     * Darstellung einer vorhandenen Wert-Variable nur dann neu setzen, wenn sie sich geändert hat.
     * RegisterVariable* findet die Variable nur direkt unter der Instanz – liegt sie in einem Themen-Ordner,
     * wird sie dafür kurz zurückgeholt und danach wieder einsortiert. Name und Position bleiben unverändert.
     */
    private function MaintainPresentation(string $ident, string $descriptor, $presentation): void
    {
        $varID = $this->VarID($ident);
        if (!$varID) {
            return;
        }
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        if (($meta[$descriptor]['ps'] ?? null) === $this->PresentationKey($presentation)) {
            return;
        }
        $parent = IPS_GetParent($varID);
        if ($parent !== $this->InstanceID) {
            IPS_SetParent($varID, $this->InstanceID);
        }
        $this->RegisterByType($ident, IPS_GetName($varID), IPS_GetVariable($varID)['VariableType'], $presentation);
        if ($parent !== $this->InstanceID) {
            IPS_SetParent($varID, $parent);
        }
        $this->RememberPresentation($descriptor, $ident, $presentation);
        $this->SendDebug('Darstellung', IPS_GetName($varID) . ' aktualisiert', 0);
    }

    /** Merkt die gesetzte Darstellung je Datenpunkt (nur für die Wert-Variable, nicht für „(Zeitpunkt)“) */
    private function RememberPresentation(string $descriptor, string $ident, $presentation): void
    {
        if ($ident !== BMWCarDataDescriptors::Ident($descriptor)) {
            return;
        }
        $meta = json_decode($this->ReadAttributeString('Meta'), true) ?: [];
        $key = $this->PresentationKey($presentation);
        if (($meta[$descriptor]['ps'] ?? null) !== $key) {
            $meta[$descriptor]['ps'] = $key;
            $this->WriteAttributeString('Meta', json_encode($meta));
        }
    }

    private function PresentationKey($presentation): string
    {
        return md5(json_encode($presentation));
    }

    private function DeleteVar(string $ident): void
    {
        $id = $this->VarID($ident);
        if (!$id) {
            return;
        }
        if (IPS_GetParent($id) === $this->InstanceID) {
            $this->UnregisterVariable($ident);
        } else {
            IPS_DeleteVariable($id);
        }
    }

    /** Variablen in die Themen-Ordner verschieben (oder zurück) und leere Ordner entfernen */
    private function ArrangeGroupFolders(): void
    {
        $known = json_decode($this->ReadAttributeString('Descriptors'), true) ?: [];
        foreach ($known as $descriptor) {
            $ident = BMWCarDataDescriptors::Ident($descriptor);
            foreach ([$ident, $ident . '_T'] as $varIdent) {
                $id = $this->VarID($varIdent);
                if (!$id) {
                    continue;
                }
                $target = $this->ParentFor($descriptor);
                if (IPS_GetParent($id) !== $target) {
                    IPS_SetParent($id, $target);   // ID, Archiv und Verknüpfungen bleiben erhalten
                }
            }
        }
        foreach ($this->GroupFolderIDs() as $folderID) {
            if (count(IPS_GetChildrenIDs($folderID)) === 0) {
                IPS_DeleteInstance($folderID);
            }
        }
    }

    // ================================================================ intern: Tokens & API

    private function StoreTokens(array $data): void
    {
        $this->WriteAttributeString('AccessToken', (string) ($data['access_token'] ?? ''));
        if (!empty($data['refresh_token'])) {
            $this->WriteAttributeString('RefreshToken', (string) $data['refresh_token']);
        }
        if (!empty($data['id_token'])) {
            $this->WriteAttributeString('IdToken', (string) $data['id_token']);
        }
        $gcid = (string) ($data['gcid'] ?? '');
        if ($gcid === '' && !empty($data['id_token'])) {
            $gcid = $this->GcidFromIdToken((string) $data['id_token']);
        }
        if ($gcid !== '') {
            $this->WriteAttributeString('GCID', $gcid);
        }
        $this->WriteAttributeInteger('TokenExpires', time() + (int) ($data['expires_in'] ?? 3600));
    }

    /** Falls BMW die GCID nicht separat liefert: aus dem id_token (JWT, Feld „sub“) lesen */
    private function GcidFromIdToken(string $jwt): string
    {
        $parts = explode('.', $jwt);
        if (count($parts) < 2) {
            return '';
        }
        $claims = json_decode((string) base64_decode(strtr($parts[1], '-_', '+/')), true);
        return is_array($claims) ? (string) ($claims['gcid'] ?? ($claims['sub'] ?? '')) : '';
    }

    private function ScheduleTokenRefresh(): void
    {
        // 45 Minuten nach Ausstellung bzw. 5 Minuten vor Ablauf – je nachdem, was früher ist
        $due = min($this->ReadAttributeInteger('TokenExpires') - 300, time() + 45 * 60);
        $this->SetTimerInterval('TokenRefresh', max(30, $due - time()) * 1000);
    }

    private function EnsureAccessToken(): bool
    {
        if ($this->ReadAttributeString('RefreshToken') === '') {
            return false;
        }
        if ($this->ReadAttributeInteger('TokenExpires') - 60 < time()) {
            return $this->RefreshTokens();
        }
        return $this->ReadAttributeString('AccessToken') !== '';
    }

    /** Container mit allen angezeigten Werten (plus Grundauswahl). Wird neu angelegt, wenn sich die Auswahl ändert. */
    private function EnsureContainer(): string
    {
        $hidden = $this->HiddenDescriptors();
        $wanted = array_values(array_unique(array_merge(
            (array) json_decode($this->ReadAttributeString('Descriptors'), true),
            BMWCarDataDescriptors::CONTAINER_DESCRIPTORS
        )));
        $wanted = array_values(array_filter($wanted, fn($d) => !isset($hidden[$d])));
        sort($wanted);
        $sig = md5(json_encode($wanted));
        $id = $this->ReadAttributeString('ContainerID');
        if ($id !== '' && $this->ReadAttributeString('ContainerSig') === $sig) {
            return $id;
        }
        if ($id !== '') {
            $this->ApiRequest('DELETE', '/customers/containers/' . rawurlencode($id));   // alte Auswahl aufräumen
        }
        $id = '';
        $fallback = array_values(array_filter(BMWCarDataDescriptors::CONTAINER_DESCRIPTORS, fn($d) => !isset($hidden[$d])));
        foreach ([$wanted, $fallback] as $try) {
            [$code, $data] = $this->ApiRequest('POST', '/customers/containers', [
                'name'                 => self::CONTAINER_NAME,
                'purpose'              => 'Symcon',
                'technicalDescriptors' => $try
            ]);
            $id = is_array($data) ? (string) ($data['containerId'] ?? '') : '';
            $this->SendDebug('API', 'Container mit ' . count($try) . ' Werten: ' . ($id !== '' ? 'angelegt' : 'abgelehnt (HTTP ' . $code . ')'), 0);
            if ($id !== '' || $code === 429) {
                break;
            }
        }
        $this->WriteAttributeString('ContainerID', $id);
        $this->WriteAttributeString('ContainerSig', $id !== '' ? $sig : '');
        return $id;
    }

    /** API-Aufruf mit Tageslimit. Rückgabe [HTTP-Code, JSON-Array|null] */
    private function ApiRequest(string $method, string $path, ?array $json = null): array
    {
        if ($this->ApiCallsLeft() <= 0) {
            $this->SendDebug('API', 'Tageslimit erreicht – kein Abruf', 0);
            return [429, ['error' => 'Tageslimit von ' . self::API_DAY_LIMIT . ' Abrufen erreicht']];
        }
        $this->CountApiCall();
        $headers = [
            'Authorization: Bearer ' . $this->ReadAttributeString('AccessToken'),
            'x-version: v1',
            'Accept: application/json'
        ];
        $body = null;
        if ($json !== null) {
            $headers[] = 'Content-Type: application/json';
            $body = json_encode($json);
        }
        [$code, $raw] = $this->HttpRequest($method, self::URL_API . $path, $headers, $body);
        if ($code === 429) {
            // BMW meldet: Kontingent verbraucht (z. B. durch andere Programme mit derselben BMW ID)
            $this->WriteAttributeString('ApiQuota', json_encode(['day' => date('Y-m-d'), 'count' => self::API_DAY_LIMIT]));
        }
        $this->UpdateApiVariable();
        return [$code, json_decode($raw, true)];
    }

    /** Variable „API-Abrufe heute übrig“ aktualisieren */
    private function UpdateApiVariable(): void
    {
        $left = $this->ApiCallsLeft();
        if (@$this->GetIDForIdent('ApiCallsLeft') && $this->GetValue('ApiCallsLeft') !== $left) {
            $this->SetValue('ApiCallsLeft', $left);
        }
    }

    private function ApiCallsLeft(): int
    {
        $quota = json_decode($this->ReadAttributeString('ApiQuota'), true);
        if (!is_array($quota) || ($quota['day'] ?? '') !== date('Y-m-d')) {
            return self::API_DAY_LIMIT;
        }
        return max(0, self::API_DAY_LIMIT - (int) $quota['count']);
    }

    private function CountApiCall(): void
    {
        $quota = json_decode($this->ReadAttributeString('ApiQuota'), true);
        if (!is_array($quota) || ($quota['day'] ?? '') !== date('Y-m-d')) {
            $quota = ['day' => date('Y-m-d'), 'count' => 0];
        }
        $quota['count']++;
        $this->WriteAttributeString('ApiQuota', json_encode($quota));
    }

    /** HTTP-Aufruf. Rückgabe [HTTP-Code, Antworttext] – protected, damit Tests ihn ersetzen können. */
    protected function HttpRequest(string $method, string $url, array $headers, ?string $body): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => 20
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $response = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        $this->SendDebug('HTTP ' . $method . ' ' . $code, preg_replace('/\?.*$/', '', $url) . ($error !== '' ? ' – ' . $error : ''), 0);
        if ($response === false) {
            return [0, ''];
        }
        if ($code >= 400) {
            $this->SendDebug('HTTP Antwort', (string) $response, 0);
        }
        return [$code, (string) $response];
    }

    // ================================================================ intern: Socket & Hilfen

    private function GetParentID(): int
    {
        return (int) (IPS_GetInstance($this->InstanceID)['ConnectionID'] ?? 0);
    }

    private function ParentActive(): bool
    {
        $parentID = $this->GetParentID();
        return $parentID > 0 && IPS_GetInstance($parentID)['InstanceStatus'] === 102;
    }

    /** Client Socket auf BMW einstellen und öffnen/schließen. */
    private function ConfigureSocket(bool $open): void
    {
        $parentID = $this->GetParentID();
        if ($parentID <= 0) {
            return;
        }
        $config = json_decode(IPS_GetConfiguration($parentID), true) ?: [];
        $wanted = ['Host' => self::STREAM_HOST, 'Port' => self::STREAM_PORT, 'Open' => $open];
        foreach ($this->SslKeys($config) as $key) {
            $wanted[$key] = true;
        }
        $changed = false;
        foreach ($wanted as $key => $value) {
            if (array_key_exists($key, $config) && $config[$key] !== $value) {
                IPS_SetProperty($parentID, $key, $value);
                $changed = true;
            }
        }
        if ($changed) {
            $this->SendDebug('Socket', $open ? 'öffnen' : 'schließen', 0);
            @IPS_ApplyChanges($parentID);
        }
    }

    /** Name der SSL-Einstellung des Client Socket (je nach Symcon-Version unterschiedlich).
     *  Host-/Zertifikatsprüfung bleibt so, wie sie im Socket eingestellt ist. */
    private function SslKeys(array $config): array
    {
        $keys = [];
        foreach (['UseSSL', 'SSL'] as $key) {
            if (array_key_exists($key, $config)) {
                $keys[] = $key;
            }
        }
        return $keys;
    }

    private function StopAll(): void
    {
        $this->SetTimerInterval('TokenRefresh', 0);
        $this->SetTimerInterval('KeepAlive', 0);
        $this->SetTimerInterval('AutoFetch', 0);
        $this->SetTimerInterval('EventFetch', 0);
        if (!$this->LoginPending()) {
            $this->SetTimerInterval('LoginPoll', 0);
        }
        $this->SetMqttState(false);
        $this->ConfigureSocket(false);
    }

    private function GetPendingLogin(): ?array
    {
        $login = json_decode($this->ReadAttributeString('DeviceLogin'), true);
        if (!is_array($login) || (int) ($login['expires'] ?? 0) < time()) {
            return null;
        }
        return $login;
    }

    private function LoginPending(): bool
    {
        return $this->GetPendingLogin() !== null;
    }

    private function LoginHintText(array $login): string
    {
        return 'Link unten im Browser öffnen, mit der BMW ID anmelden und den Code ' . $login['user_code']
            . ' bestätigen (gültig bis ' . date('H:i', (int) $login['expires']) . ' Uhr). Die Instanz meldet sich danach von selbst.';
    }

    private function LoginStateText(): string
    {
        if ($this->ReadAttributeString('RefreshToken') === '') {
            return 'Status: nicht angemeldet';
        }
        $vin = $this->EffectiveVIN();
        return 'Status: angemeldet' . ($vin !== '' ? ' – Fahrzeug ' . $vin : ' – VIN noch unbekannt')
            . ' – Token gültig bis ' . date('H:i', $this->ReadAttributeInteger('TokenExpires')) . ' Uhr (wird automatisch erneuert)';
    }

    private function ErrorText($data): string
    {
        if (!is_array($data)) {
            return '';
        }
        $text = (string) ($data['error_description'] ?? ($data['message'] ?? ($data['error'] ?? '')));
        return $text !== '' ? '(' . $text . ')' : '';
    }

    private function SetStatusIfChanged(int $status): void
    {
        if ($this->GetStatus() !== $status) {
            $this->SetStatus($status);
        }
    }
}

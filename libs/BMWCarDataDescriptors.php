<?php

declare(strict_types=1);

/*
 * Deutsche Namen für bekannte BMW-CarData-Datenpunkte.
 * Nicht aufgeführte Datenpunkte bekommen automatisch einen Namen aus ihrem Schlüssel.
 * Schlüssel nach dem BMW-CarData-Katalog (Stand 2026).
 */
final class BMWCarDataDescriptors
{
    public const NAMES = [
        // Batterie / Hochvolt
        'vehicle.drivetrain.batteryManagement.header'                         => 'Ladestand Hochvoltbatterie',
        'vehicle.powertrain.electric.battery.stateOfCharge.displayed'          => 'Ladestand (Anzeige)',
        'vehicle.powertrain.electric.battery.stateOfCharge.target'             => 'Ziel-Ladestand',
        'vehicle.powertrain.electric.battery.stateOfHealth.displayed'          => 'Batteriegesundheit',
        'vehicle.drivetrain.batteryManagement.maxEnergy'                       => 'Energieinhalt Batterie',
        'vehicle.drivetrain.batteryManagement.batterySizeMax'                  => 'Batteriegröße max.',
        'vehicle.drivetrain.electricEngine.hvsMaxEnergyAbsolute'               => 'Batterieenergie max.',
        'vehicle.electricalSystem.battery.stateOfCharge'                       => '12-V-Batterie Ladestand',
        'vehicle.electricalSystem.battery.voltage'                             => '12-V-Batterie Spannung',

        // Laden
        'vehicle.drivetrain.electricEngine.charging.status'                    => 'Ladestatus',
        'vehicle.drivetrain.electricEngine.charging.hvStatus'                  => 'HV-Systemstatus',
        'vehicle.drivetrain.electricEngine.charging.level'                     => 'Ladestand (Prognose)',
        'vehicle.powertrain.electric.battery.charging.power'                   => 'Ladeleistung',
        'vehicle.drivetrain.electricEngine.charging.acAmpere'                  => 'Ladestrom AC',
        'vehicle.drivetrain.electricEngine.charging.acVoltage'                 => 'Ladespannung AC',
        'vehicle.drivetrain.electricEngine.charging.phaseNumber'               => 'Ladephasen',
        'vehicle.drivetrain.electricEngine.charging.timeRemaining'             => 'Restladezeit',
        'vehicle.drivetrain.electricEngine.charging.timeToFullyCharged'        => 'Zeit bis voll geladen',
        'vehicle.drivetrain.electricEngine.charging.smeEnergyDeltaFullyCharged' => 'Energie bis voll geladen',
        'vehicle.drivetrain.electricEngine.charging.method'                    => 'Lademethode',
        'vehicle.drivetrain.electricEngine.charging.chargingMode'              => 'Lademodus',
        'vehicle.drivetrain.electricEngine.charging.connectionType'            => 'Ladeanschlussart',
        'vehicle.drivetrain.electricEngine.charging.connectorStatus'           => 'Ladestecker Status',
        'vehicle.drivetrain.electricEngine.charging.profile.mode'              => 'Ladeprofil',
        'vehicle.drivetrain.electricEngine.charging.reasonChargingEnd'         => 'Grund Ladeende',
        'vehicle.drivetrain.electricEngine.charging.lastChargingReason'        => 'Letzter Ladegrund',
        'vehicle.drivetrain.electricEngine.charging.lastChargingResult'        => 'Letztes Ladeergebnis',
        'vehicle.powertrain.electric.battery.charging.acLimit.selected'        => 'Ladestrom-Limit',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.overall.gridEnergy' => 'Geladene Energie gesamt',
        'vehicle.body.chargingPort.status'                                     => 'Ladeanschluss Status',
        'vehicle.body.chargingPort.lockedStatus'                               => 'Ladestecker verriegelt',
        'vehicle.body.chargingPort.plugEventId'                                => 'Ladestecker Ereignis-ID',
        'vehicle.body.flap.isLocked'                                           => 'Ladeklappe verriegelt',
        'vehicle.powertrain.tractionBattery.charging.port.anyPosition.isPlugged' => 'Ladekabel eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.anyPosition.flap.isOpen' => 'Ladeklappe offen',

        // Reichweite / Verbrauch
        'vehicle.drivetrain.electricEngine.kombiRemainingElectricRange'        => 'Reichweite elektrisch',
        'vehicle.drivetrain.electricEngine.remainingElectricRange'             => 'Reichweite (beim Laden)',
        'vehicle.drivetrain.lastRemainingRange'                                => 'Reichweite gesamt',
        'vehicle.drivetrain.totalRemainingRange'                               => 'Reichweite gesamt (Schätzung)',
        'vehicle.drivetrain.avgElectricRangeConsumption'                       => 'Durchschnittsverbrauch',
        'vehicle.drivetrain.fuelSystem.level'                                  => 'Tankfüllstand',
        'vehicle.drivetrain.fuelSystem.remainingFuel'                          => 'Tankinhalt',
        'vehicle.drivetrain.fuelSystem.remainingFuelRange'                     => 'Reichweite Tank',

        // Fahrzeug
        'vehicle.vehicle.travelledDistance'                                    => 'Kilometerstand',
        'vehicle.isMoving'                                                     => 'Fährt',
        'vehicle.drivetrain.engine.isActive'                                   => 'Zündung an',
        'vehicle.drivetrain.engine.isIgnitionOn'                               => 'Antrieb aktiv',
        'vehicle.vehicle.avgSpeed'                                             => 'Durchschnittsgeschwindigkeit',
        'vehicle.vehicle.avgAuxPower'                                          => 'Nebenverbraucher-Leistung',
        'vehicle.vehicle.deepSleepModeActive'                                  => 'Tiefschlafmodus',
        'vehicle.body.lights.isRunningOn'                                      => 'Licht an',
        'vehicle.vehicle.preConditioning.activity'                             => 'Vorklimatisierung',
        'vehicle.vehicle.preConditioning.remainingTime'                        => 'Vorklimatisierung Restzeit',

        // Position
        'vehicle.cabin.infotainment.navigation.currentLocation.latitude'       => 'Position Breitengrad',
        'vehicle.cabin.infotainment.navigation.currentLocation.longitude'      => 'Position Längengrad',
        'vehicle.cabin.infotainment.navigation.currentLocation.altitude'       => 'Position Höhe',
        'vehicle.cabin.infotainment.navigation.currentLocation.heading'        => 'Fahrtrichtung',
        'vehicle.cabin.infotainment.navigation.destinationSet.distance'        => 'Entfernung zum Ziel',
        'vehicle.cabin.infotainment.navigation.destinationSet.arrivalTime'     => 'Ankunftszeit',

        // Türen, Fenster, Klappen
        'vehicle.cabin.door.lock.status'                                       => 'Zentralverriegelung',
        'vehicle.cabin.door.status'                                            => 'Türen gesamt',
        'vehicle.cabin.door.row1.driver.isOpen'                                => 'Tür vorne links offen',
        'vehicle.cabin.door.row1.passenger.isOpen'                             => 'Tür vorne rechts offen',
        'vehicle.cabin.door.row2.driver.isOpen'                                => 'Tür hinten links offen',
        'vehicle.cabin.door.row2.passenger.isOpen'                             => 'Tür hinten rechts offen',
        'vehicle.cabin.window.row1.driver.status'                              => 'Fenster vorne links',
        'vehicle.cabin.window.row1.passenger.status'                           => 'Fenster vorne rechts',
        'vehicle.cabin.window.row2.driver.status'                              => 'Fenster hinten links',
        'vehicle.cabin.window.row2.passenger.status'                           => 'Fenster hinten rechts',
        'vehicle.cabin.sunroof.status'                                         => 'Schiebedach',
        'vehicle.body.hood.isOpen'                                             => 'Motorhaube offen',
        'vehicle.body.trunk.isOpen'                                            => 'Heckklappe offen',
        'vehicle.body.trunk.isLocked'                                          => 'Heckklappe verriegelt',
        'vehicle.vehicle.antiTheftAlarmSystem.alarm.armStatus'                 => 'Alarmanlage',

        // Reifen
        'vehicle.chassis.axle.row1.wheel.left.tire.pressure'                   => 'Reifendruck vorne links',
        'vehicle.chassis.axle.row1.wheel.right.tire.pressure'                  => 'Reifendruck vorne rechts',
        'vehicle.chassis.axle.row2.wheel.left.tire.pressure'                   => 'Reifendruck hinten links',
        'vehicle.chassis.axle.row2.wheel.right.tire.pressure'                  => 'Reifendruck hinten rechts',
        'vehicle.chassis.axle.row1.wheel.left.tire.pressureTarget'             => 'Reifendruck Soll vorne links',
        'vehicle.chassis.axle.row1.wheel.right.tire.pressureTarget'            => 'Reifendruck Soll vorne rechts',
        'vehicle.chassis.axle.row2.wheel.left.tire.pressureTarget'             => 'Reifendruck Soll hinten links',
        'vehicle.chassis.axle.row2.wheel.right.tire.pressureTarget'            => 'Reifendruck Soll hinten rechts',
        'vehicle.chassis.axle.row1.wheel.left.tire.temperature'                => 'Reifentemperatur vorne links',
        'vehicle.chassis.axle.row1.wheel.right.tire.temperature'               => 'Reifentemperatur vorne rechts',
        'vehicle.chassis.axle.row2.wheel.left.tire.temperature'                => 'Reifentemperatur hinten links',
        'vehicle.chassis.axle.row2.wheel.right.tire.temperature'               => 'Reifentemperatur hinten rechts',

        // Service / Fahrten
        'vehicle.status.serviceDistance.next'                                  => 'Nächster Service in',
        'vehicle.status.serviceTime.inspectionDateLegal'                       => 'Nächste HU',
        'vehicle.status.checkControlMessages'                                  => 'Check-Control-Meldungen',
        'vehicle.status.conditionBasedServices'                                => 'Serviceumfänge',
        'vehicle.trip.segment.end.travelledDistance'                           => 'Letzte Fahrt Strecke',
        'vehicle.trip.segment.end.time'                                        => 'Letzte Fahrt Ende',
        'vehicle.trip.segment.end.drivetrain.batteryManagement.hvSoc'          => 'Ladestand am Fahrtende',
        'vehicle.vehicle.averageWeeklyDistanceShortTerm'                       => 'Strecke pro Woche',
        'vehicle.vehicleIdentification.basicVehicleData'                       => 'Fahrzeugdaten',
    ];

    /** Datenpunkte für den einmaligen API-Abruf (Container). Bewährte Liste, siehe README. */
    public const CONTAINER_DESCRIPTORS = [
        'vehicle.drivetrain.batteryManagement.header',
        'vehicle.drivetrain.electricEngine.charging.acAmpere',
        'vehicle.drivetrain.electricEngine.charging.acVoltage',
        'vehicle.powertrain.electric.battery.preconditioning.automaticMode.statusFeedback',
        'vehicle.vehicle.avgAuxPower',
        'vehicle.powertrain.tractionBattery.charging.port.anyPosition.flap.isOpen',
        'vehicle.powertrain.tractionBattery.charging.port.anyPosition.isPlugged',
        'vehicle.drivetrain.electricEngine.charging.timeToFullyCharged',
        'vehicle.powertrain.electric.battery.charging.acLimit.selected',
        'vehicle.drivetrain.electricEngine.charging.method',
        'vehicle.drivetrain.electricEngine.charging.profile.mode',
        'vehicle.body.chargingPort.plugEventId',
        'vehicle.drivetrain.electricEngine.charging.phaseNumber',
        'vehicle.trip.segment.end.drivetrain.batteryManagement.hvSoc',
        'vehicle.trip.segment.accumulated.drivetrain.electricEngine.recuperationTotal',
        'vehicle.drivetrain.electricEngine.remainingElectricRange',
        'vehicle.drivetrain.electricEngine.charging.timeRemaining',
        'vehicle.drivetrain.electricEngine.charging.hvStatus',
        'vehicle.drivetrain.electricEngine.charging.lastChargingReason',
        'vehicle.drivetrain.electricEngine.charging.lastChargingResult',
        'vehicle.powertrain.electric.battery.preconditioning.manualMode.statusFeedback',
        'vehicle.drivetrain.electricEngine.charging.reasonChargingEnd',
        'vehicle.powertrain.electric.battery.stateOfCharge.target',
        'vehicle.powertrain.electric.battery.stateOfCharge.displayed',
        'vehicle.body.chargingPort.lockedStatus',
        'vehicle.drivetrain.electricEngine.charging.level',
        'vehicle.powertrain.electric.battery.stateOfHealth.displayed',
        'vehicle.vehicleIdentification.basicVehicleData',
        'vehicle.drivetrain.batteryManagement.batterySizeMax',
        'vehicle.drivetrain.batteryManagement.maxEnergy',
        'vehicle.powertrain.electric.battery.charging.power',
        'vehicle.drivetrain.electricEngine.charging.status',
        'vehicle.vehicle.travelledDistance',
        'vehicle.drivetrain.fuelSystem.level',
        'vehicle.drivetrain.fuelSystem.remainingFuel',
        'vehicle.electricalSystem.battery.voltage',
        'vehicle.electricalSystem.battery.stateOfCharge',
        'vehicle.electricalSystem.battery.stateOfChargePlausibility',
    ];

    /** Gruppen in Anzeige-Reihenfolge */
    public const GROUPS = [
        'laden'     => 'Batterie & Laden',
        'verbrauch' => 'Reichweite & Verbrauch',
        'fahrt'     => 'Fahrzeug & Fahrten',
        'position'  => 'Position & Navigation',
        'tueren'    => 'Türen, Fenster & Klappen',
        'klima'     => 'Klima & Vorklimatisierung',
        'reifen'    => 'Reifen',
        'service'   => 'Service & 12-V-Batterie',
        'info'      => 'Fahrzeuginfo',
        'sonstiges' => 'Sonstiges'
    ];

    /** Zuordnung Schlüssel → Gruppe (erste passende Regel gewinnt) */
    private const GROUP_RULES = [
        '/navigation|learningNavigation/'                                                         => 'position',
        '/consumptionOverLifeTime|[Rr]ange|fuelSystem|hvsMaxEnergyAbsolute|recuperation|energyConsumption/' => 'verbrauch',
        '/climate|[Pp]re[Cc]onditioning|hvac|seat|steering/'                                    => 'klima',
        '/batteryManagement|powertrain\.electric|electricEngine|chargingPort|body\.flap|tractionBattery/' => 'laden',
        '/cabin\.door|cabin\.window|sunroof|convertible|body\.hood|body\.trunk|antiTheft|body\.lights|mirror/' => 'tueren',
        '/chassis|tire/'                                                                          => 'reifen',
        '/status\.|serviceDemand|sevice|teleservice|electricalSystem|diagnostic|electronicControlUnit/' => 'service',
        '/trip\.|vehicle\.vehicle\.|isMoving|drivetrain\.engine|[Ss]peed|internalCombustionEngine/' => 'fahrt',
        '/vehicleIdentification|infotainment|sim\.|look\.|extras|privacy|channel|timeSetting/' => 'info'
    ];

    /** Gruppe eines Datenpunkts */
    public static function Group(string $descriptor): string
    {
        foreach (self::GROUP_RULES as $pattern => $group) {
            if (preg_match($pattern, $descriptor)) {
                return $group;
            }
        }
        return 'sonstiges';
    }

    /** Rang innerhalb der Gruppe: bekannte Werte in Tabellen-Reihenfolge, sonst null (→ alphabetisch dahinter) */
    public static function Rank(string $descriptor): ?int
    {
        $index = array_search($descriptor, array_keys(self::NAMES), true);
        return $index === false ? null : (int) $index;
    }

    /** Lesbarer Name: bekannte Übersetzung oder aus dem Schlüssel gebildet */
    public static function Name(string $descriptor): string
    {
        if (isset(self::NAMES[$descriptor])) {
            return self::NAMES[$descriptor];
        }
        $name = preg_replace('/^vehicle\./', '', $descriptor);
        return (string) $name;
    }

    /** Variablen-Ident aus dem Schlüssel (nur Buchstaben, Ziffern, Unterstrich) */
    public static function Ident(string $descriptor): string
    {
        $short = preg_replace('/^vehicle\./', '', $descriptor);
        return 'D_' . preg_replace('/[^A-Za-z0-9]/', '_', (string) $short);
    }

    /** Einheit von BMW in Symcon-Suffix umwandeln */
    public static function Suffix(?string $unit): string
    {
        if ($unit === null || $unit === '') {
            return '';
        }
        $map = [
            'celsius' => '°C', 'C' => '°C', 'degC' => '°C',
            'percent' => '%', 'PERCENT' => '%',
            'kilometers' => 'km', 'KILOMETERS' => 'km', 'KM' => 'km',
            'kilowatt' => 'kW', 'kilowatthours' => 'kWh', 'kwh' => 'kWh', 'KWH' => 'kWh', 'kw' => 'kW', 'KW' => 'kW',
            'volt' => 'V', 'ampere' => 'A',
            'minutes' => 'min', 'MINUTES' => 'min', 'hours' => 'h',
            'kmh' => 'km/h', 'km/h' => 'km/h', 'kilopascal' => 'kPa'
        ];
        return ' ' . ($map[$unit] ?? $unit);
    }

    /** Nachkommastellen je Datenpunkt */
    public static function Digits(string $descriptor, $value): int
    {
        if (stripos($descriptor, 'latitude') !== false || stripos($descriptor, 'longitude') !== false) {
            return 6;
        }
        if (is_int($value)) {
            return 0;
        }
        return 2;
    }
}

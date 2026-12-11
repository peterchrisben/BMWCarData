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

        // Weitere Werte aus dem BMW-CarData-Katalog
        'vehicle.body.chargingPort.combinedStatus' => 'Ladeanschluss verbunden',
        'vehicle.body.chargingPort.dcStatus' => 'Ladeanschluss DC',
        'vehicle.body.chargingPort.isHospitalityActive' => 'Ladestecker nach Ladeende verriegelt',
        'vehicle.body.chargingPort.isoSessionId' => 'Ladesitzungs-ID',
        'vehicle.body.chargingPort.statusClearText' => 'Ladeanschluss Status (Text)',
        'vehicle.body.flap.isPermanentlyUnlocked' => 'Ladeklappe dauerhaft entriegelt',
        'vehicle.body.trunk.door.isOpen' => 'Kofferraumtür offen',
        'vehicle.body.trunk.left.door.isOpen' => 'Kofferraumtür links offen',
        'vehicle.body.trunk.lower.door.isOpen' => 'Kofferraumtür unten offen',
        'vehicle.body.trunk.right.door.isOpen' => 'Kofferraumtür rechts offen',
        'vehicle.body.trunk.upper.door.isOpen' => 'Kofferraumtür oben offen',
        'vehicle.body.trunk.window.isOpen' => 'Heckscheibe offen',
        'vehicle.cabin.climate.timers.overwriteTimer.action' => 'Klima-Timer einmalig',
        'vehicle.cabin.climate.timers.overwriteTimer.hour' => 'Klima-Timer einmalig Stunde',
        'vehicle.cabin.climate.timers.overwriteTimer.minute' => 'Klima-Timer einmalig Minute',
        'vehicle.cabin.climate.timers.weekdaysTimer1.action' => 'Klima-Timer 1',
        'vehicle.cabin.climate.timers.weekdaysTimer1.hour' => 'Klima-Timer 1 Stunde',
        'vehicle.cabin.climate.timers.weekdaysTimer1.minute' => 'Klima-Timer 1 Minute',
        'vehicle.cabin.climate.timers.weekdaysTimer2.action' => 'Klima-Timer 2',
        'vehicle.cabin.climate.timers.weekdaysTimer2.hour' => 'Klima-Timer 2 Stunde',
        'vehicle.cabin.climate.timers.weekdaysTimer2.minute' => 'Klima-Timer 2 Minute',
        'vehicle.cabin.convertible.roofRetractableStatus' => 'Cabriodach beweglich',
        'vehicle.cabin.convertible.roofStatus' => 'Cabriodach',
        'vehicle.cabin.door.row1.driver.position' => 'Tür vorne links Stellung',
        'vehicle.cabin.door.row1.passenger.position' => 'Tür vorne rechts Stellung',
        'vehicle.cabin.door.row2.driver.position' => 'Tür hinten links Stellung',
        'vehicle.cabin.door.row2.passenger.position' => 'Tür hinten rechts Stellung',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.targetTemperature' => 'Vorklimatisierung Solltemperatur',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.targetTemperature' => 'Sofortklimatisierung Solltemperatur',
        'vehicle.cabin.hvac.preconditioning.configuration.isRemoteEngineStartDisclaimer' => 'Hinweis Fernklimatisierung bestätigt',
        'vehicle.cabin.hvac.preconditioning.status.comfortState' => 'Vorklimatisierung Modus',
        'vehicle.cabin.hvac.preconditioning.status.isExteriorMirrorHeatingActive' => 'Spiegelheizung',
        'vehicle.cabin.hvac.preconditioning.status.progress' => 'Vorklimatisierung Fortschritt',
        'vehicle.cabin.hvac.preconditioning.status.rearDefrostActive' => 'Heckscheibenheizung',
        'vehicle.cabin.hvac.preconditioning.status.remainingRunningTime' => 'Vorklimatisierung Restlaufzeit',
        'vehicle.cabin.hvac.statusAirPurification' => 'Luftreinigung',
        'vehicle.cabin.infotainment.displayUnit.distance' => 'Einheit Entfernung (Tacho)',
        'vehicle.cabin.infotainment.hmi.distanceUnit' => 'Einheit Entfernung (Infotainment)',
        'vehicle.cabin.infotainment.isMobilePhoneConnected' => 'Handy verbunden',
        'vehicle.cabin.infotainment.navigation.currentLocation.fixStatus' => 'GPS-Empfang',
        'vehicle.cabin.infotainment.navigation.currentLocation.numberOfSatellites' => 'GPS-Satelliten',
        'vehicle.cabin.infotainment.navigation.destinationSet.latitude' => 'Navigationsziel Breitengrad',
        'vehicle.cabin.infotainment.navigation.destinationSet.longitude' => 'Navigationsziel Längengrad',
        'vehicle.cabin.infotainment.navigation.pointsOfInterests.available' => 'Navigation freie Speicherplätze',
        'vehicle.cabin.infotainment.navigation.pointsOfInterests.max' => 'Navigation Speicherplätze max.',
        'vehicle.cabin.infotainment.navigation.remainingRange' => 'Restreichweite (Navigation)',
        'vehicle.cabin.steeringWheel.heating' => 'Lenkradheizung',
        'vehicle.cabin.sunroof.overallStatus' => 'Schiebedach gesamt',
        'vehicle.cabin.sunroof.relativePosition' => 'Schiebedach Position',
        'vehicle.cabin.sunroof.shade.position' => 'Sonnenrollo Position',
        'vehicle.cabin.sunroof.tiltStatus' => 'Schiebedach gekippt',
        'vehicle.channel.ista.obfcm.lastTransmissionStatus' => 'Verbrauchsdaten-Übertragung (OBFCM)',
        'vehicle.channel.ngtp.timeVehicle' => 'Uhrzeit im Fahrzeug',
        'vehicle.channel.teleservice.lastAutomaticServiceCallTime' => 'Letzter automatischer Service-Anruf',
        'vehicle.channel.teleservice.lastBreakdownCallTime' => 'Letzter Pannenruf',
        'vehicle.channel.teleservice.lastManualCallTime' => 'Letzter manueller Service-Anruf',
        'vehicle.channel.teleservice.lastTeleserviceReportTime' => 'Letzter Teleservice-Bericht',
        'vehicle.channel.teleservice.status' => 'Teleservice',
        'vehicle.chassis.axle.wheel.tire.diagnosis' => 'Reifendiagnose',
        'vehicle.drivetrain.electricEngine.charging.acRestriction.factor' => 'AC-Ladebegrenzung Stufe',
        'vehicle.drivetrain.electricEngine.charging.acRestriction.isChosen' => 'AC-Ladebegrenzung gewählt',
        'vehicle.drivetrain.electricEngine.charging.authentication.status' => 'Lade-Authentifizierung',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.engineOff.gridEnergy' => 'Geladene Energie (Motor aus)',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.engineOff.referenceDistance' => 'Referenzstrecke (Motor aus)',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.engineOn.gridEnergy' => 'Geladene Energie (Motor an)',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.engineOn.referenceDistance' => 'Referenzstrecke (Motor an)',
        'vehicle.drivetrain.electricEngine.charging.consumptionOverLifeTime.overall.referenceDistance' => 'Referenzstrecke gesamt',
        'vehicle.drivetrain.electricEngine.charging.hvpmFinishReason' => 'Grund Ladeende (System)',
        'vehicle.drivetrain.electricEngine.charging.isImmediateChargingSystemReason' => 'Sofortladen durch System',
        'vehicle.drivetrain.electricEngine.charging.isSingleImmediateCharging' => 'Einmalig sofort laden',
        'vehicle.drivetrain.electricEngine.charging.modeDeviation' => 'Abweichung vom Lademodus',
        'vehicle.drivetrain.electricEngine.charging.profile.climatizationActive' => 'Klimatisierung beim Laden',
        'vehicle.drivetrain.electricEngine.charging.profile.isRcpConfigComplete' => 'Ladeprofil vollständig eingerichtet',
        'vehicle.drivetrain.electricEngine.charging.profile.preference' => 'Ladepräferenz',
        'vehicle.drivetrain.electricEngine.charging.profile.settings.biDirectionalCharging.departureTimeRelevant' => 'Abfahrtszeit berücksichtigen',
        'vehicle.drivetrain.electricEngine.charging.profile.settings.biDirectionalCharging.dischargeAllowed' => 'Entladen erlaubt (bidirektional)',
        'vehicle.drivetrain.electricEngine.charging.profile.timerType' => 'Lade-Timer Art',
        'vehicle.drivetrain.electricEngine.charging.routeOptimizedChargingStatus' => 'Routenoptimiertes Laden',
        'vehicle.drivetrain.electricEngine.charging.windowSelection' => 'Günstigstes Ladefenster gewählt',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.inChargeDepleting.fuel' => 'Kraftstoff gesamt (Batterie entladend)',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.inChargeDepleting.referenceDistanceEngineOff' => 'Referenzstrecke elektrisch (Motor aus)',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.inChargeDepleting.referenceDistanceEngineOn' => 'Referenzstrecke elektrisch (Motor an)',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.inChargeIncreasing.fuel' => 'Kraftstoff gesamt (Batterie ladend)',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.inChargeIncreasing.referenceDistance' => 'Referenzstrecke (Batterie ladend)',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.overall.fuel' => 'Kraftstoffverbrauch gesamt',
        'vehicle.drivetrain.fuelSystem.consumptionOverLifeTime.overall.referenceDistance' => 'Referenzstrecke Kraftstoff',
        'vehicle.drivetrain.internalCombustionEngine.engine.ect' => 'Kühlmitteltemperatur',
        'vehicle.electricalSystem.battery.serviceDemand.recharge' => '12-V-Batterie nachladen',
        'vehicle.electricalSystem.battery.serviceDemand.replace' => '12-V-Batterie Zustand',
        'vehicle.electricalSystem.battery.stateOfChargePlausibility' => '12-V-Batterie Ladestand plausibel',
        'vehicle.electricalSystem.battery48V.stateOfHealth.displayed' => '48-V-Batterie Zustand',
        'vehicle.electronicControlUnit.diagnosticTroubleCodes.raw' => 'Fehlerspeicher',
        'vehicle.extras.optionalEquipment.code' => 'Sonderausstattung',
        'vehicle.learningNavigation' => 'Lernende Navigation',
        'vehicle.look.image' => 'Fahrzeugbild',
        'vehicle.powertrain.electric.battery.biDirectionalCharging.availability' => 'Bidirektionales Laden',
        'vehicle.powertrain.electric.battery.charging.acLimit.isActive' => 'Ladestrom-Begrenzung aktiv',
        'vehicle.powertrain.electric.battery.charging.acLimit.max' => 'Ladestrom max.',
        'vehicle.powertrain.electric.battery.charging.acLimit.min' => 'Ladestrom min.',
        'vehicle.powertrain.electric.battery.charging.acousticLimit' => 'Leises Laden',
        'vehicle.powertrain.electric.battery.charging.authenticationStatus' => 'Lade-Anmeldung',
        'vehicle.powertrain.electric.battery.charging.batteryCarePersisted.isActive' => 'Batterieschonung aktiv',
        'vehicle.powertrain.electric.battery.charging.batteryCarePersisted.isPreservingChargingMode' => 'Batterieschonendes Laden',
        'vehicle.powertrain.electric.battery.charging.batteryCarePersisted.isReducedTargetSoe' => 'Reduziertes Ladeziel',
        'vehicle.powertrain.electric.battery.charging.cableCheckVoltage' => 'Kabelprüfspannung',
        'vehicle.powertrain.electric.battery.charging.dcChargingModeActive' => 'DC-Lademodus',
        'vehicle.powertrain.electric.battery.charging.history.sessionsList' => 'Ladehistorie',
        'vehicle.powertrain.electric.battery.charging.preferenceSmartCharging' => 'Smart Charging Option',
        'vehicle.powertrain.electric.battery.charging.settingsList' => 'Ladeeinstellungen je Standort',
        'vehicle.powertrain.electric.battery.preconditioning.automaticMode.statusFeedback' => 'Batterie-Vorkonditionierung automatisch',
        'vehicle.powertrain.electric.battery.preconditioning.manualMode.statusFeedback' => 'Batterie-Vorkonditionierung manuell',
        'vehicle.powertrain.electric.battery.preconditioning.state' => 'Batterie-Vorkonditionierung',
        'vehicle.powertrain.electric.battery.stateOfCharge.targetMin' => 'Ziel-Ladestand min.',
        'vehicle.powertrain.electric.battery.stateOfCharge.targetSoCForProfessionalMode' => 'Ziel-Ladestand Profi-Modus',
        'vehicle.powertrain.electric.chargingDuration.displayControl' => 'Anzeige Ladedauer',
        'vehicle.powertrain.electric.departureTime.displayControl' => 'Anzeige Abfahrtszeit',
        'vehicle.powertrain.electric.range.displayControl' => 'Anzeige Reichweite',
        'vehicle.powertrain.electric.range.target' => 'Reichweite bei Ziel-Ladestand',
        'vehicle.powertrain.tractionBattery.charging.port.anyPosition.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe automatisch',
        'vehicle.privacySettings.dataCollection.regulations.obfcm' => 'Zustimmung Verbrauchsdaten (OBFCM)',
        'vehicle.serviceDemand.defect.id' => 'Live-Diagnose',
        'vehicle.sevice.preferredSevicePartner' => 'Bevorzugter Servicepartner',
        'vehicle.sim.status' => 'SIM-Karte',
        'vehicle.status.conditionBasedServicesAverageDistancePerDay' => 'Strecke pro Tag (Durchschnitt)',
        'vehicle.status.conditionBasedServicesCount' => 'Anzahl Servicemeldungen',
        'vehicle.status.serviceDistance.yellow' => 'Service-Hinweis ab Strecke',
        'vehicle.status.serviceTime.hUandAuServiceYellow' => 'HU/AU-Hinweis ab',
        'vehicle.status.serviceTime.yellow' => 'Service-Hinweis ab Zeit',
        'vehicle.trip.segment.accumulated.acceleration.starsAverage' => 'Fahrstil Beschleunigen',
        'vehicle.trip.segment.accumulated.chassis.brake.starsAverage' => 'Fahrstil Vorausschauend',
        'vehicle.trip.segment.accumulated.drivetrain.electricEngine.energyConsumptionComfort' => 'Letzte Fahrt Verbrauch (Comfort)',
        'vehicle.trip.segment.accumulated.drivetrain.electricEngine.recuperationTotal' => 'Letzte Fahrt Rekuperation',
        'vehicle.trip.segment.accumulated.drivetrain.transmission.setting.fractionDriveEcoPro' => 'Letzte Fahrt Anteil ECO PRO',
        'vehicle.trip.segment.accumulated.drivetrain.transmission.setting.fractionDriveEcoProPlus' => 'Letzte Fahrt Anteil ECO PRO+',
        'vehicle.trip.segment.accumulated.drivetrain.transmission.setting.fractionDriveElectric' => 'Letzte Fahrt Anteil elektrisch',
        'vehicle.vehicle.antiTheftAlarmSystem.alarm.activationTime' => 'Alarmanlage aktiviert um',
        'vehicle.vehicle.antiTheftAlarmSystem.alarm.isOn' => 'Alarmanlage eingeschaltet',
        'vehicle.vehicle.averageWeeklyDistanceLongTerm' => 'Strecke pro Woche (langfristig)',
        'vehicle.vehicle.preConditioning.error' => 'Vorklimatisierung Fehler',
        'vehicle.vehicle.preConditioning.isRemoteEngineRunning' => 'Motor läuft für Vorklimatisierung',
        'vehicle.vehicle.preConditioning.isRemoteEngineStartAllowed' => 'Motorstart für Vorklimatisierung erlaubt',
        'vehicle.vehicle.speedRange.lowerBound' => 'Geschwindigkeit von',
        'vehicle.vehicle.speedRange.upperBound' => 'Geschwindigkeit bis',
        'vehicle.vehicle.timeSetting' => 'Zeitzone im Fahrzeug',
        'vehicle.vehicleIdentification.connectedDriveContractList' => 'ConnectedDrive Verträge',
        'vehicle.powertrain.tractionBattery.charging.port.frontLeft.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe vorne links automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.frontLeft.flap.isOpen' => 'Ladeklappe vorne links offen',
        'vehicle.powertrain.tractionBattery.charging.port.frontLeft.isPlugged' => 'Ladekabel vorne links eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.frontMiddle.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe vorne Mitte automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.frontMiddle.flap.isOpen' => 'Ladeklappe vorne Mitte offen',
        'vehicle.powertrain.tractionBattery.charging.port.frontMiddle.isPlugged' => 'Ladekabel vorne Mitte eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.frontRight.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe vorne rechts automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.frontRight.flap.isOpen' => 'Ladeklappe vorne rechts offen',
        'vehicle.powertrain.tractionBattery.charging.port.frontRight.isPlugged' => 'Ladekabel vorne rechts eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.rearLeft.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe hinten links automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.rearLeft.flap.isOpen' => 'Ladeklappe hinten links offen',
        'vehicle.powertrain.tractionBattery.charging.port.rearLeft.isPlugged' => 'Ladekabel hinten links eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.rearMiddle.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe hinten Mitte automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.rearMiddle.flap.isOpen' => 'Ladeklappe hinten Mitte offen',
        'vehicle.powertrain.tractionBattery.charging.port.rearMiddle.isPlugged' => 'Ladekabel hinten Mitte eingesteckt',
        'vehicle.powertrain.tractionBattery.charging.port.rearRight.flap.isAutomaticOpenAndCloseActive' => 'Ladeklappe hinten rechts automatisch',
        'vehicle.powertrain.tractionBattery.charging.port.rearRight.flap.isOpen' => 'Ladeklappe hinten rechts offen',
        'vehicle.powertrain.tractionBattery.charging.port.rearRight.isPlugged' => 'Ladekabel hinten rechts eingesteckt',
        'vehicle.cabin.seat.row1.driverSide.heating' => 'Sitzheizung vorne links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row1.driverSide.heating' => 'Vorklimatisierung Sitzheizung vorne links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row1.driverSide.heating' => 'Sofortklimatisierung Sitzheizung vorne links',
        'vehicle.cabin.seat.row1.driverSide.cooling' => 'Sitzbelüftung vorne links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row1.driverSide.cooling' => 'Vorklimatisierung Sitzbelüftung vorne links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row1.driverSide.cooling' => 'Sofortklimatisierung Sitzbelüftung vorne links',
        'vehicle.cabin.seat.row1.passengerSide.heating' => 'Sitzheizung vorne rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row1.passengerSide.heating' => 'Vorklimatisierung Sitzheizung vorne rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row1.passengerSide.heating' => 'Sofortklimatisierung Sitzheizung vorne rechts',
        'vehicle.cabin.seat.row1.passengerSide.cooling' => 'Sitzbelüftung vorne rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row1.passengerSide.cooling' => 'Vorklimatisierung Sitzbelüftung vorne rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row1.passengerSide.cooling' => 'Sofortklimatisierung Sitzbelüftung vorne rechts',
        'vehicle.cabin.seat.row2.driverSide.heating' => 'Sitzheizung hinten links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row2.driverSide.heating' => 'Vorklimatisierung Sitzheizung hinten links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row2.driverSide.heating' => 'Sofortklimatisierung Sitzheizung hinten links',
        'vehicle.cabin.seat.row2.driverSide.cooling' => 'Sitzbelüftung hinten links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row2.driverSide.cooling' => 'Vorklimatisierung Sitzbelüftung hinten links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row2.driverSide.cooling' => 'Sofortklimatisierung Sitzbelüftung hinten links',
        'vehicle.cabin.seat.row2.passengerSide.heating' => 'Sitzheizung hinten rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row2.passengerSide.heating' => 'Vorklimatisierung Sitzheizung hinten rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row2.passengerSide.heating' => 'Sofortklimatisierung Sitzheizung hinten rechts',
        'vehicle.cabin.seat.row2.passengerSide.cooling' => 'Sitzbelüftung hinten rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row2.passengerSide.cooling' => 'Vorklimatisierung Sitzbelüftung hinten rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row2.passengerSide.cooling' => 'Sofortklimatisierung Sitzbelüftung hinten rechts',
        'vehicle.cabin.seat.row3.driverSide.heating' => 'Sitzheizung 3. Reihe links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row3.driverSide.heating' => 'Vorklimatisierung Sitzheizung 3. Reihe links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row3.driverSide.heating' => 'Sofortklimatisierung Sitzheizung 3. Reihe links',
        'vehicle.cabin.seat.row3.driverSide.cooling' => 'Sitzbelüftung 3. Reihe links',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row3.driverSide.cooling' => 'Vorklimatisierung Sitzbelüftung 3. Reihe links',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row3.driverSide.cooling' => 'Sofortklimatisierung Sitzbelüftung 3. Reihe links',
        'vehicle.cabin.seat.row3.passengerSide.heating' => 'Sitzheizung 3. Reihe rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row3.passengerSide.heating' => 'Vorklimatisierung Sitzheizung 3. Reihe rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row3.passengerSide.heating' => 'Sofortklimatisierung Sitzheizung 3. Reihe rechts',
        'vehicle.cabin.seat.row3.passengerSide.cooling' => 'Sitzbelüftung 3. Reihe rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.seat.row3.passengerSide.cooling' => 'Vorklimatisierung Sitzbelüftung 3. Reihe rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.seat.row3.passengerSide.cooling' => 'Sofortklimatisierung Sitzbelüftung 3. Reihe rechts',
        'vehicle.cabin.hvac.preconditioning.configuration.defaultSettings.steeringWheel.heating' => 'Vorklimatisierung Lenkradheizung',
        'vehicle.cabin.hvac.preconditioning.configuration.directStartSettings.steeringWheel.heating' => 'Sofortklimatisierung Lenkradheizung',
    ];

    /** Übersetzung der Textwerte, die BMW schickt (Katalog-Stand 2026) */
    public const VALUES = [
        'INVALID' => 'Unbekannt',
        'UNKNOWN' => 'Unbekannt',
        'SIGNAL_INVALID' => 'Unbekannt',
        'CONNECTED' => 'Verbunden',
        'DISCONNECTED' => 'Nicht verbunden',
        'ERROR' => 'Fehler',
        'OK' => 'OK',
        'HOSPITALITY_ACTIVE' => 'Verriegelt',
        'HOSPITALITY_INACTIVE' => 'Nicht verriegelt',
        'CHARGING_CABLE_LOCKED' => 'Verriegelt',
        'CHARGING_CABLE_NOT_LOCKED' => 'Nicht verriegelt',
        'CHARGING_CABLE_LOCKING_ERROR_DETECTED' => 'Verriegelungsfehler',
        'FLAP_LOCKED' => 'Verriegelt',
        'FLAP_UNLOCKED' => 'Entriegelt',
        'NO_ACTION' => 'Keine Aktion',
        'OPEN' => 'Offen',
        'CLOSED' => 'Geschlossen',
        'INTERMEDIATE' => 'Teilweise offen',
        'OPEN_TILT' => 'Gekippt',
        'INTERMEDIATE_TILT' => 'Teilweise gekippt',
        'CLOSEDSECURED' => 'Geschlossen',
        'OPENSECURED' => 'Offen',
        'ACTIVATE' => 'Ein',
        'DEACTIVATE' => 'Aus',
        'LOCKED' => 'Verriegelt',
        'UNLOCKED' => 'Entriegelt',
        'SECURED' => 'Gesichert',
        'SELECTIVE-LOCKED' => 'Teilweise verriegelt',
        'SELECTIVELOCKED' => 'Teilweise verriegelt',
        'AUTOMATIC' => 'Automatisch',
        'NO_CHANGE' => 'Unverändert',
        'OFF' => 'Aus',
        'ON' => 'Ein',
        'COMFORT_COOLING' => 'Kühlen',
        'COMFORT_HEATING' => 'Heizen',
        'COMFORT_UNDEFINED' => 'Unbestimmt',
        'COMFORT_VENTILATION' => 'Lüften',
        'DEFROST' => 'Enteisen',
        'NOT_ACTIVE' => 'Nicht aktiv',
        'PURIFIED' => 'Luft gereinigt',
        'PURIFYING_ONGOING' => 'Reinigt Luft',
        'UNFILTERED' => 'Ungefiltert',
        'km' => 'Kilometer',
        'miles' => 'Meilen',
        'KILOMETERS' => 'Kilometer',
        'MILES' => 'Meilen',
        'GPS_FIX_2D' => 'GPS 2D',
        'GPS_FIX_3D' => 'GPS 3D',
        'NO_FIX' => 'Kein GPS-Empfang',
        'ECU_COMMUNICATION_ERROR' => 'Kommunikationsfehler',
        'MANUFACTURER_EXCLUDED' => 'Vom Hersteller ausgeschlossen',
        'VEHICLE_MANIPULATION_DETECTED' => 'Manipulation erkannt',
        'IDLE' => 'Bereit',
        'PENDING' => 'Ausstehend',
        'SUCCESSFUL' => 'Erfolgreich',
        'SUCCESS' => 'Erfolgreich',
        'FAILED' => 'Fehlgeschlagen',
        'MAXCHARGING' => 'Maximal',
        'MINCHARGING' => 'Minimal',
        'REDUCEDCHARGING' => 'Reduziert',
        'CHOSEN' => 'Ja',
        'NOTCHOSEN' => 'Nein',
        'AUTHORIZATION_ERROR' => 'Autorisierungsfehler',
        'AUTHORIZATION_SUCCESSFUL' => 'Autorisiert',
        'AUTHORIZATION_TIMEOUT' => 'Autorisierung abgelaufen',
        'CERTIFICATE_UPDATE_ERROR' => 'Zertifikatsfehler',
        'CONTRACT_SERVICE_NOT_SUPPORTED_ERROR' => 'Vertrag nicht unterstützt',
        'HIGH_LEVEL_COMMUNICATION_ERROR' => 'Kommunikationsfehler',
        'NVM_READ_CERTIFICATE_ERROR' => 'Zertifikatsfehler',
        'TRANSPORT_LAYER_ERROR' => 'Übertragungsfehler',
        'XML_SECURITY_ERROR' => 'Sicherheitsfehler',
        'NORMAL_PROGNOSE_BASED' => 'Normal',
        'PLC_MODE' => 'Kommunikation mit Ladestation',
        'STEP_BASED' => 'Stufenweise',
        'CONDUCTIVE' => 'Kabel',
        'INDUCTIVE' => 'Induktiv',
        'CHARGING' => 'Lädt',
        'FINISHED_FULLY_CHARGED' => 'Fertig, voll geladen',
        'FINISHED_NOT_FULL' => 'Fertig, nicht voll',
        'NOT_CHARGING' => 'Lädt nicht',
        'WAITING_FOR_CHARGING' => 'Wartet auf Laden',
        'CHARGING_GOAL_REACHED' => 'Ladeziel erreicht',
        'CHARGING_STATION_FAILURE' => 'Fehler an der Ladestation',
        'CONNECTOR_REMOVED' => 'Stecker gezogen',
        'END_REQUESTED_BY_DRIVER' => 'Vom Fahrer beendet',
        'HV_SYSTEM_FAILURE' => 'Fehler Hochvoltsystem',
        'NO_PARKING_LOCK' => 'Parksperre nicht eingelegt',
        'PARKING_LOCK_FAILED' => 'Parksperre-Fehler',
        'POWERGRID_FAILED' => 'Stromausfall',
        'DIRECT_CHG_ONCE_ACTIVE' => 'Aktiv',
        'DIRECT_CHG_ONCE_NOT_ACTIVE' => 'Nicht aktiv',
        'AC_TYPE1PLUG' => 'AC (Typ-1-Stecker)',
        'AC_TYPE2PLUG' => 'AC (Typ-2-Stecker)',
        'NOCHARGING' => 'Lädt nicht',
        'BIDIRECTIONAL_CHARGING' => 'Bidirektionales Laden',
        'CHARGING_IN_TIMESLOT' => 'Laden im Zeitfenster',
        'CHARGING_TIMESLOT' => 'Ladezeitfenster',
        'DC_DYNAMIC' => 'DC dynamisch',
        'DC_DYNAMIC_MALIBU' => 'DC dynamisch',
        'DC_DYNAMIC_MIN_SOE_PROTECTION' => 'DC, Mindestladestand-Schutz',
        'IMMEDIATE_CHARGING' => 'Sofortladen',
        'IMMEDIATE_CHARGING_NOT_SUPPORTED_BY_EVSE' => 'Sofortladen von Ladestation nicht unterstützt',
        'IMMEDIATE_CHARGING_WAKE_UP_LIMIT_REACHED' => 'Sofortladen: Weckgrenze erreicht',
        'NO_DEVIATION' => 'Keine Abweichung',
        'SMART_CHARGING' => 'Smart Charging',
        'NO_CHARGING' => 'Lädt nicht',
        'CHARGING_WINDOW' => 'Ladefenster',
        'NO_PRESELECTION' => 'Keine Vorauswahl',
        'CHARGING_PAUSED' => 'Laden pausiert',
        'HV_BATTERY_FULLY_CHARGED' => 'Batterie voll geladen',
        'NO_CHARGING_END_SINCE_IPF_WAKEUP' => 'Kein Ladeende seit Aufwecken',
        'CUSTOMER_INTERACTION_AC_CHARGING_STOP_LATCH' => 'Laden am Stecker beendet',
        'CUSTOMER_INTERACTION_AC_CHARGING_STOP_VIA_APP' => 'Laden per App beendet',
        'CUSTOMER_INTERACTION_AC_CHARGING_STOP_VIA_KEY' => 'Laden per Schlüssel beendet',
        'CUSTOMER_INTERACTION_AC_CHARGING_STOP_WALLBOX' => 'Laden an der Wallbox beendet',
        'CUSTOMER_INTERACTION_APP_CHARGING_TARGET_REACHED' => 'Ladeziel aus App erreicht',
        'CUSTOMER_INTERACTION_APP_UNPLUG_CABLE_ONCE' => 'Kabel-Entriegelung per App',
        'CUSTOMER_INTERACTION_CHARGING_STOP_VIA_CHARGING_STOP_BUTTON_SOCKET' => 'Laden per Taste an der Ladebuchse beendet',
        'CUSTOMER_INTERACTION_HMI_CHARGING_TARGET_REACHED' => 'Ladeziel aus Fahrzeug erreicht',
        'CUSTOMER_INTERACTION_HMI_UNPLUG_CABLE_ONCE' => 'Kabel-Entriegelung im Fahrzeug',
        'DISCHARGE_NOT_POSSIBLE_INCOMPATIBLE_ADAPTER' => 'Entladen nicht möglich: Adapter',
        'DISCHARGE_NOT_POSSIBLE_INCOMPATIBLE_CONSUMER' => 'Entladen nicht möglich: Verbraucher',
        'DISCHARGE_NOT_POSSIBLE_INTERNAL_ERROR' => 'Entladen nicht möglich: Fehler',
        'DISCHARGE_NOT_POSSIBLE_SOE_TOO_LOW' => 'Entladen nicht möglich: Ladestand zu niedrig',
        'DISCHARGE_NOT_POSSIBLE_VOLTAGE_TOO_HIGH' => 'Entladen nicht möglich: Spannung zu hoch',
        'FLEXCHARGER_AC_DC_FAULT_CURRENT' => 'Ladekabel: Fehlerstrom',
        'FLEXCHARGER_CHARGING_CURRENT_TOO_HIGH' => 'Ladekabel: Strom zu hoch',
        'FLEXCHARGER_EVSE_INTERNAL_ERROR' => 'Ladekabel: interner Fehler',
        'FLEXCHARGER_EVSE_TEMPERATURE_ERROR' => 'Ladekabel: Temperaturfehler',
        'FLEXCHARGER_GRID_ERROR' => 'Ladekabel: Netzfehler',
        'FLEXCHARGER_GRID_TEMPERATURE_ERROR' => 'Ladekabel: Temperatur am Netz',
        'FLEXCHARGER_INCORRECT_REACTION_TIME_PWM' => 'Ladekabel: Kommunikationsfehler',
        'FLEXCHARGER_PE_FAULT' => 'Ladekabel: Schutzleiterfehler',
        'INFRASTRUCTURE_AC_MAXIMUM_GRID_ERROR_REACHED' => 'Ladestation: Netzfehler',
        'INFRASTRUCTURE_AUTHENTIFICATION_ERROR' => 'Ladestation: Anmeldefehler',
        'INFRASTRUCTURE_CHARGE_READINESS_TIMEOUT' => 'Ladestation nicht bereit',
        'INFRASTRUCTURE_DC_CCS_COMMUNICATION_ERROR' => 'DC-Ladestation: Kommunikationsfehler',
        'INFRASTRUCTURE_DC_CCS_COMMUNICATION_ERROR_FAILED_RESPONSE_CODE' => 'DC-Ladestation: Kommunikationsfehler',
        'INFRASTRUCTURE_DC_CCS_EVSE_MALFUNCTION_EMERGENCY_SHUTDOWN' => 'DC-Ladestation: Notabschaltung',
        'INFRASTRUCTURE_DC_CCS_EVSE_SHUTDOWN' => 'DC-Ladestation abgeschaltet',
        'INFRASTRUCTURE_DC_CCS_PRECHARGE_ERROR' => 'DC-Ladestation: Vorladefehler',
        'INFRASTRUCTURE_DC_CCS_STATIC_PILOT' => 'DC-Ladestation: Signalfehler',
        'INFRASTRUCTURE_DC_GBT_CST_MESSAGE' => 'DC-Ladestation: Abbruch',
        'INFRASTRUCTURE_DC_GBT_ISOLATION_ERROR_DETECTED' => 'DC-Ladestation: Isolationsfehler',
        'INFRASTRUCTURE_INEFFICIENT_CHARGING_LOW_POWER' => 'Ladeleistung zu gering',
        'INFRASTRUCTURE_NO_AC_VOLTAGE' => 'Keine Netzspannung',
        'INFRASTRUCTURE_NO_ENERGY_TRANSFER' => 'Kein Stromfluss',
        'INFRASTRUCTURE_PHYSICAL_LIMITS_REACHED_TARGET_SOE_NOT_REACHABLE' => 'Ladeziel nicht erreichbar',
        'INFRASTRUCTURE_STATION_NOT_COMPATIBLE' => 'Ladestation nicht kompatibel',
        'PLUG_AND_CHARGE_CONTRACT_ERROR' => 'Plug & Charge: Vertragsfehler',
        'PLUG_AND_CHARGE_TLS_ERROR' => 'Plug & Charge: Verbindungsfehler',
        'SMART_CHARGING_CHARGING_PROFILE_INVALID' => 'Smart Charging: Ladeprofil ungültig',
        'SMART_CHARGING_TARIFF_SELECTION_INVALID' => 'Smart Charging: Tarif ungültig',
        'VEHICLE_CABLE_LOCKING_ERROR' => 'Fahrzeug: Kabelverriegelung',
        'VEHICLE_CONFIGURATION_ERROR_400V_800V' => 'Fahrzeug: Konfigurationsfehler',
        'VEHICLE_DCDC_ERROR' => 'Fahrzeug: Wandlerfehler',
        'VEHICLE_FUSI_CABLE_LOCK_ERROR' => 'Fahrzeug: Kabelverriegelung',
        'VEHICLE_HV_BATTERY_COMMUNICATION_ERROR' => 'Fahrzeug: Batterie-Kommunikation',
        'VEHICLE_HV_BATTERY_ERROR' => 'Fahrzeug: Batteriefehler',
        'VEHICLE_HV_BATTERY_MAXIMAL_CURRENT_OVERSHOOT' => 'Fahrzeug: Batteriestrom zu hoch',
        'VEHICLE_ISOLATION_ERROR' => 'Fahrzeug: Isolationsfehler',
        'VEHICLE_LT3_OVERSHOOT' => 'Fahrzeug: Grenzwert überschritten',
        'VEHICLE_MAXIMUM_TEMPERATURE_CHARGING_SOCKET_OVERSHOOT' => 'Fahrzeug: Ladebuchse zu heiß',
        'VEHICLE_PLC_BOOTUP_ERROR' => 'Fahrzeug: Kommunikationsfehler',
        'VEHICLE_PLC_COMMUNICATION_NOT_POSSIBLE' => 'Fahrzeug: keine Kommunikation',
        'ROUTE_OPTIMIZED_CHARGING_IN_PROGRESS' => 'Läuft',
        'ROUTE_OPTIMIZED_SOC_TARGET_REACHED' => 'Ziel erreicht',
        'CHARGINGACTIVE' => 'Lädt',
        'CHARGINGDISRUPTED' => 'Laden gestört',
        'CHARGINGENDED' => 'Laden beendet',
        'CHARGINGERROR' => 'Ladefehler',
        'CHARGINGINTERRUPTED' => 'Laden unterbrochen',
        'CHARGINGPAUSED' => 'Laden pausiert',
        'INITIALIZATION' => 'Startet',
        'AVAILABLE' => 'Verfügbar',
        'NOT_AVAILABLE' => 'Nicht verfügbar',
        'BPT_AND_IMO_DISABLED' => 'Deaktiviert',
        'BPT_ONLY_FOR_EMERGENCY_POWER_SUPPLY' => 'Nur Notstrom',
        'DISABLED_HVS' => 'Deaktiviert (Batterie)',
        'DISABLED_IMO_POSSIBLE' => 'Deaktiviert',
        'DISABLED_LONG_TERM' => 'Dauerhaft deaktiviert',
        'DISABLED_MALIBU' => 'Deaktiviert',
        'AC_LIMIT_ACTIVE' => 'Aktiv',
        'AC_LIMIT_INACTIVE' => 'Nicht aktiv',
        'LIMITED' => 'Begrenzt',
        'UNLIMITED' => 'Unbegrenzt',
        'DONE_EIM' => 'Angemeldet',
        'DONE_PLC_EIM' => 'Angemeldet',
        'DONE_PNC' => 'Angemeldet (Plug & Charge)',
        'FAILED_PLC_EIM' => 'Anmeldung fehlgeschlagen',
        'FAILED_PNC' => 'Plug & Charge fehlgeschlagen',
        'NOT_STARTED' => 'Nicht gestartet',
        'STARTED_EIM' => 'Anmeldung läuft',
        'STARTED_PLC_EIM' => 'Anmeldung läuft',
        'STARTED_PNC' => 'Plug & Charge läuft',
        'EFFICIENT' => 'Effizient',
        'PERFORMANCE' => 'Leistung',
        'STANDARD' => 'Standard',
        'CO2_OPTIMIZED' => 'CO₂-optimiert',
        'PRICE_OPTIMIZED' => 'Preisoptimiert',
        'RENEWABLE_ENERGEY' => 'Erneuerbare Energie',
        'TEMP_OFF' => 'Vorübergehend aus',
        'ON_CHARGE' => 'Ein (zum Laden)',
        'ON_DRIVE' => 'Ein (zur Fahrt)',
        'AUTOMATIC_ON' => 'Automatisch ein',
        'MANUAL_ON_CHARGE' => 'Manuell ein (zum Laden)',
        'ON_LEGACY' => 'Ein',
        'REMOTE_OFF' => 'Per App aus',
        'REMOTE_ON_CHARGE' => 'Per App ein (zum Laden)',
        'REMOTE_ON_DRIVE' => 'Per App ein (zur Fahrt)',
        'DISPLAY_CHARGING_DURATION' => 'Ladedauer anzeigen',
        'NO_DISPLAY_CHARGING_DURATION' => 'Ladedauer nicht anzeigen',
        'NO_DISPLAY_TIME_FOR_CHARGING' => 'Keine Ladezeit anzeigen',
        'DISPLAY_DEPARTURE_TIME' => 'Abfahrtszeit anzeigen',
        'DISPLAY_DEPARTURE_TIME_WITH_V2XSOE' => 'Abfahrtszeit mit Ladestand anzeigen',
        'DONT_DISPLAY' => 'Nicht anzeigen',
        'doorsOnly' => 'Nur Türen',
        'doorsTiltCabin' => 'Türen, Neigung und Innenraum',
        'unarmed' => 'Aus',
        'cooling' => 'Kühlt',
        'heating' => 'Heizt',
        'inactive' => 'Aus',
        'standby' => 'Bereit',
        'ventilation' => 'Lüftet',
        'ComponentFailure' => 'Bauteilfehler',
        'HeaterFailure' => 'Heizungsfehler',
        'LowBattery' => 'Batterie zu schwach',
        'LowFuel' => 'Tank fast leer',
        'OpenOrUnlocked' => 'Offen oder entriegelt',
        'QuotaExceeded' => 'Zu oft genutzt',
        'manual' => 'Manuell',
        'summertime' => 'Sommerzeit',
        'utc' => 'UTC',
        'wintertime' => 'Winterzeit',
    ];

    /** Textwert übersetzen (unbekannte Werte bleiben unverändert, Datum/Uhrzeit wird lesbar formatiert) */
    public static function TranslateValue(string $value): string
    {
        if (isset(self::VALUES[$value])) {
            return self::VALUES[$value];
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2}(\.\d+)?)?(Z|[+-]\d{2}:?\d{2})?$/', $value)) {
            $ts = strtotime($value);
            if ($ts !== false) {
                return date('d.m.Y H:i', $ts);
            }
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $ts = strtotime($value);
            if ($ts !== false) {
                return date('d.m.Y', $ts);
            }
        }
        return $value;
    }

    /** Beschriftung für Ja/Nein-Werte: [true, false] */
    public static function BoolCaptions(string $descriptor): array
    {
        $last = substr($descriptor, (int) strrpos($descriptor, '.') + 1);
        switch (true) {
            case $last === 'isPlugged':
                return ['Eingesteckt', 'Nicht eingesteckt'];
            case $last === 'isMoving':
                return ['Fährt', 'Steht'];
            case $last === 'isPermanentlyUnlocked':
                return ['Ja', 'Nein'];
            case $last === 'isLocked':
                return ['Verriegelt', 'Entriegelt'];
            case $last === 'isOpen':
                return ['Offen', 'Geschlossen'];
            case $last === 'isMobilePhoneConnected':
                return ['Verbunden', 'Nicht verbunden'];
            case in_array($last, ['isOn', 'isRunningOn', 'isIgnitionOn', 'isRemoteEngineRunning'], true)
                || $descriptor === 'vehicle.drivetrain.engine.isActive':
                return ['Ein', 'Aus'];
            case (bool) preg_match('/Active$/', $last):
                return ['Aktiv', 'Aus'];
            default:
                return ['Ja', 'Nein'];
        }
    }

    /** Darstellung für Ja/Nein-Werte (Wertanzeige mit deutschen Beschriftungen) */
    public static function BoolPresentation(string $descriptor): array
    {
        [$yes, $no] = self::BoolCaptions($descriptor);
        $option = fn(bool $value, string $caption): array => [
            // nur die laut Symcon-Doku erlaubten Unterparameter – unbekannte (z. B. ContentColor*) brechen ApplyChanges ab
            'Value' => $value, 'Caption' => $caption, 'IconActive' => false, 'IconValue' => '', 'ColorActive' => false, 'ColorValue' => -1
        ];
        return [
            'PRESENTATION' => VARIABLE_PRESENTATION_VALUE_PRESENTATION,
            'OPTIONS'      => json_encode([$option(false, $no), $option(true, $yes)])
        ];
    }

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
    public static function Name(string $descriptor, bool $translate = true): string
    {
        if ($translate && isset(self::NAMES[$descriptor])) {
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
            'kmh' => 'km/h', 'km/h' => 'km/h', 'kilopascal' => 'kPa',
            'degrees' => '°', 'degree' => '°', 'Celsius' => '°C', 's' => 's', 'seconds' => 's',
            'months' => 'Monate', 'weeks' => 'Wochen', 'days' => 'Tage', 'stars' => 'Sterne', 'liters' => 'l', 'l' => 'l'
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

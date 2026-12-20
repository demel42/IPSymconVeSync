<?php

declare(strict_types=1);

trait VeSyncLocalLib
{
    public static $IS_UNAUTHORIZED = IS_EBASE + 10;
    public static $IS_SERVERERROR = IS_EBASE + 11;
    public static $IS_HTTPERROR = IS_EBASE + 12;
    public static $IS_INVALIDDATA = IS_EBASE + 13;
    public static $IS_NOLOGIN = IS_EBASE + 14;

    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        $formStatus[] = ['code' => self::$IS_UNAUTHORIZED, 'icon' => 'error', 'caption' => 'Instance is inactive (unauthorized)'];
        $formStatus[] = ['code' => self::$IS_SERVERERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (server error)'];
        $formStatus[] = ['code' => self::$IS_HTTPERROR, 'icon' => 'error', 'caption' => 'Instance is inactive (http error)'];
        $formStatus[] = ['code' => self::$IS_INVALIDDATA, 'icon' => 'error', 'caption' => 'Instance is inactive (invalid data)'];
        $formStatus[] = ['code' => self::$IS_NOLOGIN, 'icon' => 'error', 'caption' => 'Instance is inactive (not logged in)'];

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    public static $MODE_FAN_UNKNOWN = -1;
    public static $MODE_FAN_OFF = 0;
    public static $MODE_FAN_MANUAL = 1;
    public static $MODE_FAN_AUTO = 2;
    public static $MODE_FAN_SLEEP = 3;
    public static $MODE_FAN_PET = 4;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            case self::$IS_UNAUTHORIZED:
            case self::$IS_SERVERERROR:
            case self::$IS_HTTPERROR:
            case self::$IS_INVALIDDATA:
                $class = self::$STATUS_RETRYABLE;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    private function ModuleVarProfile(string $ident): false|array
    {
        switch ($ident) {
            case 'VeSync.OnOff':
                $associations = [
                    ['Wert' => false, 'Name' => $this->Translate('Off'), 'Farbe' => -1],
                    ['Wert' => true, 'Name' => $this->Translate('On'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_BOOLEAN,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.Wifi':
                $def = [
                    'varType'       => VARIABLETYPE_INTEGER,
                    'suffix'        => ' dBm',
                    'min'           => 0,
                    'max'           => 0,
                    'stepSize'      => 0,
                    'digits'        => 0,
                    'icon'          => 'Intensity',
                    'associations'  => [],
                    'negativeColor' => false, // dBm ist immer negativ
                ];
                break;
            case 'VeSync.Percent':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'VeSync.WorkMode01234':
                $associations = [
                    ['Wert' => self::$MODE_FAN_MANUAL, 'Name' => $this->Translate('Manual'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_AUTO, 'Name' => $this->Translate('Auto'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_SLEEP, 'Name' => $this->Translate('Sleep'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_PET, 'Name' => $this->Translate('Pet'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.WorkMode0123':
                $associations = [
                    ['Wert' => self::$MODE_FAN_MANUAL, 'Name' => $this->Translate('Manual'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_AUTO, 'Name' => $this->Translate('Auto'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_SLEEP, 'Name' => $this->Translate('Sleep'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.WorkMode013':
                $associations = [
                    ['Wert' => self::$MODE_FAN_MANUAL, 'Name' => $this->Translate('Manual'), 'Farbe' => -1],
                    ['Wert' => self::$MODE_FAN_SLEEP, 'Name' => $this->Translate('Sleep'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.SpeedLevel123':
                $associations = [
                    ['Wert' => 1, 'Name' => $this->Translate('Level 1'), 'Farbe' => -1],
                    ['Wert' => 2, 'Name' => $this->Translate('Level 2'), 'Farbe' => -1],
                    ['Wert' => 3, 'Name' => $this->Translate('Level 3'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.SpeedLevel1234':
                $associations = [
                    ['Wert' => 1, 'Name' => $this->Translate('Level 1'), 'Farbe' => -1],
                    ['Wert' => 2, 'Name' => $this->Translate('Level 2'), 'Farbe' => -1],
                    ['Wert' => 3, 'Name' => $this->Translate('Level 3'), 'Farbe' => -1],
                    ['Wert' => 4, 'Name' => $this->Translate('Level 4'), 'Farbe' => -1],
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.PM25':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' µg/m³',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Snow',
                    'associations' => [],
                ];
                break;
            case 'VeSync.AQLevel':
                $associations = [
                    ['Wert' => 1, 'Name' => $this->Translate('Very good'), 'Farbe' => 0x228B22],	// PM < 15
                    ['Wert' => 2, 'Name' => $this->Translate('Good'), 'Farbe' => 0x32CD32],			// PM 16..30
                    ['Wert' => 3, 'Name' => $this->Translate('Moderate'), 'Farbe' => 0xFFFF00],		// PM 31..50
                    ['Wert' => 4, 'Name' => $this->Translate('Poor'), 'Farbe' => 0xFFA500],			// PM 51..100
                    ['Wert' => 5, 'Name' => $this->Translate('Very poor'), 'Farbe' => 0xEE0000],	// PM > 100
                ];
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => $associations,
                ];
                break;
            case 'VeSync.AQValue':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => 'Gauge',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames(): array
    {
        return [
            'VeSync.OnOff',
            'VeSync.Wifi',
            'VeSync.Percent',
            'VeSync.WorkMode01234',
            'VeSync.WorkMode0123',
            'VeSync.WorkMode013',
            'VeSync.SpeedLevel123',
            'VeSync.SpeedLevel1234',
            'VeSync.PM25',
            'VeSync.AQLevel',
            'VeSync.AQValue',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false): void
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }

    private function DeviceType2Model($deviceType): string|false
    {
        $map = [
            'Core200S'   => ['Core200S', 'LAP-C201S-AUSR', 'LAP-C202S-WUSR'],
            'Core300S'   => ['Core300S', 'LAP-C301S-WJP', 'LAP-C302S-WUSB'],
            'Core400S'   => ['Core400S', 'LAP-C401S-WJP', 'LAP-C401S-WAAA', 'LAP-C401S-WUSR'],
            'Core600S'   => ['Core600S', 'LAP-C601S-WEU', 'LAP-C601S-WUS', 'LAP-C601S-WUSR'],
            // 'LV-PUR131S' => ['LV-PUR131S', 'LV-RH131S'],
            'Vital100S'  => ['LAP-V102S-AASR', 'LAP-V102S-AUSR', 'LAP-V102S-WEU', 'LAP-V102S-WJP', 'LAP-V102S-WUS'],
            'Vital200S'  => ['LAP-V201-AUSR', 'LAP-V201S-AASR', 'LAP-V201S-WEU', 'LAP-V201S-WJP', 'LAP-V201S-WUS'],
        ];

        foreach ($map as $model => $types) {
            if (in_array($deviceType, $types)) {
                return $model;
            }
        }

        $this->SendDebug(__FUNCTION__, 'unknown deviceType "' . $deviceType . '"', 0);
        return false;
    }

    private function EncodeWorkMode(int $mode)
    {
        $map = [
            self::$MODE_FAN_MANUAL => 'manual',
            self::$MODE_FAN_AUTO   => 'auto',
            self::$MODE_FAN_SLEEP  => 'sleep',
            self::$MODE_FAN_PET    => 'pet',
        ];

        return $map[$mode] ?? '';
    }

    private function DecodeWorkMode(string $mode)
    {
        $map = [
            'off'    => self::$MODE_FAN_OFF,
            'manual' => self::$MODE_FAN_MANUAL,
            'auto'   => self::$MODE_FAN_AUTO,
            'sleep'  => self::$MODE_FAN_SLEEP,
            'pet'    => self::$MODE_FAN_PET,
        ];

        return $map[$mode] ?? self::$MODE_FAN_UNKNOWN;
    }
}

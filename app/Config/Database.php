<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';

    public array $default = [
        'DBDriver'    => 'SQLite3',
        'database'    => 'comisiones.db',
        'DBPrefix'    => '',
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'DBDebug'     => true,
    ];

    public array $tests;

    public function __construct()
    {
        $this->tests = array_replace($this->default, ['database' => ':memory:']);
        parent::__construct();
        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}

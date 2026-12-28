<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| This file will contain the settings needed to access your database.
|
| For complete instructions please consult the 'Database Connection'
| page of the User Guide.
|
| -------------------------------------------------------------------
| EXPLANATION OF VARIABLES
| -------------------------------------------------------------------
|
|	['dsn']      The full DSN string describe a connection to the database.
|	['hostname'] The hostname of your database server.
|	['username'] The username used to connect to the database
|	['password'] The password used to connect to the database
|	['database'] The name of the database you want to connect to
|	['dbdriver'] The database driver. e.g.: mysqli.
|			Currently supported:
|				 cubrid, ibase, mssql, mysql, mysqli, oci8,
|				 odbc, pdo, postgre, sqlite, sqlite3, sqlsrv
|	['dbprefix'] You can add an optional prefix, which will be added
|				 to the table name when using the  Query Builder class
|	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
|	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
|	['cache_on'] TRUE/FALSE - Enables/disables query caching
|	['cachedir'] The path to the folder where cache files should be stored
|	['char_set'] The character set used in communicating with the database
|	['dbcollat'] The character collation used in communicating with the database
|				 NOTE: For MySQL and MySQLi databases, this setting is only used
| 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7
|				 (and in table creation queries made with DB Forge).
| 				 There is an incompatibility in PHP with mysql_real_escape_string() which
| 				 can make your site vulnerable to SQL injection if you are using a
| 				 multi-byte character set and are running versions lower than these.
| 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
|	['swap_pre'] A default table prefix that should be swapped with the dbprefix
|	['encrypt']  Whether or not to use an encrypted connection.
|
|			'mysql' (deprecated), 'sqlsrv' and 'pdo/sqlsrv' drivers accept TRUE/FALSE
|			'mysqli' and 'pdo/mysql' drivers accept an array with the following options:
|
|				'ssl_key'    - Path to the private key file
|				'ssl_cert'   - Path to the public key certificate file
|				'ssl_ca'     - Path to the certificate authority file
|				'ssl_capath' - Path to a directory containing trusted CA certificates in PEM format
|				'ssl_cipher' - List of *allowed* ciphers to be used for the encryption, separated by colons (':')
|				'ssl_verify' - TRUE/FALSE; Whether verify the server certificate or not
|
|	['compress'] Whether or not to use client compression (MySQL only)
|	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|							- good for ensuring strict SQL while developing
|	['ssl_options']	Used to set various SSL options that can be used when making SSL connections.
|	['failover'] array - A array with 0 or more data for connections if the main should fail.
|	['save_queries'] TRUE/FALSE - Whether to "save" all executed queries.
| 				NOTE: Disabling this will also effectively disable both
| 				$this->db->last_query() and profiling of DB queries.
| 				When you run a query, with this setting set to TRUE (default),
| 				CodeIgniter will store the SQL statement for debugging purposes.
| 				However, this may cause high memory usage, especially if you run
| 				a lot of SQL queries ... disable this to avoid that problem.
|
| The $active_group variable lets you choose which connection group to
| make active.  By default there is only one group (the 'default' group).
|
| The $query_builder variables lets you determine whether or not to load
| the query builder class.
*/
$active_group = 'ReadDB';
$query_builder = TRUE;

// Database environment variables
$ReadHostName  = getenv('READ_DB_HOSTNAME');
$WriteHostName = getenv('WRITE_DB_HOSTNAME');
$UserName      = getenv('DB_USERNAME');
$Password      = getenv('DB_PASSWORD');
$IsTiDBCloud   = stripos($ReadHostName . ' ' . $WriteHostName, 'tidbcloud.com') !== FALSE;
$Port          = $IsTiDBCloud ? 4000 : (int) (getenv('DB_PORT') ?: 3306);

/*
| -------------------------------------------------------------------
| SSL CONFIGURATION
| -------------------------------------------------------------------
*/

$SSLConfig = [
    'ssl_ca'     => '/etc/ssl/certs/ca-certificates.crt',
    'ssl_verify' => TRUE
];

/*
| -------------------------------------------------------------------
| TEMPORARY DATABASE DEBUGGING
| -------------------------------------------------------------------
*/

error_log('[DB DEBUG] Environment: ' . ENVIRONMENT);

error_log('[DB DEBUG] PHP Version: ' . PHP_VERSION);

error_log('[DB DEBUG] MySQL Client: ' .
    mysqli_get_client_info());

error_log('[DB DEBUG] SSL Configured: ' .
    (!empty($SSLConfig) ? 'YES' : 'NO'));

error_log('[DB DEBUG] CA Path: ' .
    ($SSLConfig['ssl_ca'] ?? 'Not configured'));

error_log('[DB DEBUG] CA Readable: ' .
    (is_readable($SSLConfig['ssl_ca'] ?? '') ? 'YES' : 'NO'));

error_log('[DB DEBUG] DB Port: ' . $Port);

error_log('[DB DEBUG] Read Host Configured: ' .
    (!empty($ReadHostName) ? 'YES' : 'NO'));

error_log('[DB DEBUG] Write Host Configured: ' .
    (!empty($WriteHostName) ? 'YES' : 'NO'));

error_log('[DB DEBUG] Username Configured: ' .
    (!empty($UserName) ? 'YES' : 'NO'));

error_log('[DB DEBUG] Password Configured: ' .
    (!empty($Password) ? 'YES' : 'NO'));

/*
| -------------------------------------------------------------------
| TEMPORARY DIRECT MYSQLI CONNECTION TEST
| -------------------------------------------------------------------
| Enable using DB_CONNECTION_TEST=true in Render.
| Remove this section after troubleshooting.
| -------------------------------------------------------------------
*/

if (filter_var(
    getenv('DB_CONNECTION_TEST'),
    FILTER_VALIDATE_BOOLEAN
)) {

    $MysqliDriver = new mysqli_driver();
    $PreviousReportMode = $MysqliDriver->report_mode;

    mysqli_report(
        MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
    );

    try {

        $TestConnections = [
            'ReadDB' => [
                'hostname' => $ReadHostName,
                'database' => NULL
            ],
            'WriteDB' => [
                'hostname' => $WriteHostName,
                'database' => NULL
            ],
            'default' => [
                'hostname' => $WriteHostName,
                'database' => 'organisation'
            ]
        ];

        foreach ($TestConnections as $Group => $Config) {

            $Connection = NULL;
            $Connected = FALSE;

            error_log('[DB TEST][' . $Group . '] Starting connection test');

            try {

                if (empty($Config['hostname'])) {
                    throw new RuntimeException(
                        'Database hostname is missing'
                    );
                }

                if (empty($Port)) {
                    throw new RuntimeException(
                        'Database port is missing'
                    );
                }

                if (!is_readable($SSLConfig['ssl_ca'])) {
                    throw new RuntimeException(
                        'SSL CA certificate is not readable'
                    );
                }

                $Connection = mysqli_init();

                if (!$Connection) {
                    throw new RuntimeException(
                        'Unable to initialize mysqli'
                    );
                }

                $Connection->options(
                    MYSQLI_OPT_CONNECT_TIMEOUT,
                    10
                );

                $Connection->options(
                    MYSQLI_OPT_SSL_VERIFY_SERVER_CERT,
                    TRUE
                );

                $Connection->ssl_set(
                    NULL,
                    NULL,
                    $SSLConfig['ssl_ca'],
                    NULL,
                    NULL
                );

                $Connected = $Connection->real_connect(
                    $Config['hostname'],
                    $UserName,
                    $Password,
                    $Config['database'],
                    (int) $Port,
                    NULL,
                    MYSQLI_CLIENT_SSL
                );

                if (!$Connected) {
                    throw new RuntimeException(
                        $Connection->connect_error,
                        $Connection->connect_errno
                    );
                }

                error_log(
                    '[DB TEST][' . $Group . '] Connection SUCCESS'
                );

                $Result = $Connection->query(
                    "SHOW SESSION STATUS LIKE 'Ssl_cipher'"
                );

                $Row = $Result->fetch_assoc();

                error_log(
                    '[DB TEST][' . $Group . '] SSL Cipher: ' .
                    ($Row['Value'] ?? 'Unknown')
                );

                $Result->free();

                error_log(
                    '[DB TEST][' . $Group . '] Test completed'
                );

            } catch (Throwable $e) {

                error_log(
                    '[DB TEST][' . $Group . '] Connection FAILED'
                );

                error_log(
                    '[DB TEST][' . $Group . '] Error Code: ' .
                    $e->getCode()
                );

                error_log(
                    '[DB TEST][' . $Group . '] Error Message: ' .
                    $e->getMessage()
                );

            } finally {

                if ($Connected && $Connection instanceof mysqli) {
                    $Connection->close();
                }
            }
        }

    } finally {

        // Restore the original mysqli reporting mode
        mysqli_report($PreviousReportMode);
    }
}

/*
| -------------------------------------------------------------------
| READ DATABASE
| -------------------------------------------------------------------
*/

$db['ReadDB'] = array(
    'dsn'          => '',
    'hostname'     => $ReadHostName,
    'username'     => $UserName,
    'password'     => $Password,
    'port'         => $Port,
    'database'     => '',
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'reconnect'    => TRUE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => $SSLConfig,
    'compress'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE
);

/*
| -------------------------------------------------------------------
| WRITE DATABASE
| -------------------------------------------------------------------
*/

$db['WriteDB'] = array(
    'dsn'          => '',
    'hostname'     => $WriteHostName,
    'username'     => $UserName,
    'password'     => $Password,
    'port'         => $Port,
    'database'     => '',
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'reconnect'    => TRUE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => $SSLConfig,
    'compress'     => FALSE,
    'failover'     => array(),
    'save_queries' => TRUE
);

/*
| -------------------------------------------------------------------
| DEFAULT DATABASE
| -------------------------------------------------------------------
*/

$db['default'] = array(
    'dsn'          => '',
    'hostname'     => $WriteHostName,
    'username'     => $UserName,
    'password'     => $Password,
    'database'     => 'organisation',
    'port'         => $Port,
    'dbdriver'     => 'mysqli',
    'dbprefix'     => '',
    'pconnect'     => FALSE,
    'db_debug'     => (ENVIRONMENT !== 'production'),
    'cache_on'     => FALSE,
    'cachedir'     => '',
    'char_set'     => 'utf8',
    'dbcollat'     => 'utf8_general_ci',
    'swap_pre'     => '',
    'encrypt'      => $SSLConfig,
    'compress'     => FALSE,
    'init_command' => "SET sql_mode=''",
    'failover'     => array(),
    'save_queries' => TRUE
);

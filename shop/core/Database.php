<?php
// Single shared PDO connection used by all models.
class Database
{
    private static $DBConnect = null;

    public static function connect()
    {
        if (self::$DBConnect === null) {
            mysqli_report(MYSQLI_REPORT_OFF);

            //Connect to database
            self::$DBConnect = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
            if (!self::$DBConnect) {
                die("Unable to connect: " . mysqli_connect_error());
            }

            //Select the database
            if (!mysqli_select_db(self::$DBConnect, DB_NAME)) {
                die("Could not select database " . DB_NAME . ": " . mysqli_error(self::$DBConnect));
            }
        }
        return self::$DBConnect;
    }
}
<?php declare(strict_types=1);

abstract class Page
{
    // --- ATTRIBUTES ---

    /**
     * Reference to the MySQLi-Database that can be used
     * by all operations of the class or inherited classes.
     */
    protected MySQLi $_database;

    // --- OPERATIONS ---

    /**
     * Connects to DB and stores
     * the connection in member $_database.
     * Needs name of DB, user, password.
     */
    protected function __construct()
    {
        error_reporting(E_ALL);

        $host = "localhost";
        /********************************************/
        // This code switches from the the local installation (XAMPP) to the docker installation 
        if (gethostbyname('mariadb') != "mariadb") { // mariadb is known?
            $host = "mariadb";
        }
        /********************************************/

        $this->_database = new MySQLi($host, "public", "public", "pizzaservice");

        if (mysqli_connect_errno()) {
            throw new Exception("Connect failed: " . mysqli_connect_error());
        }

        // set charset to UTF8!!
        if (!$this->_database->set_charset("utf8")) {
            throw new Exception($this->_database->error);
        }
    }

    /**
     * Closes the DB connection and cleans up
     */
    public function __destruct()
    {
        // to do: close database
    }

    /**
     * Generates the header section of the page.
     * i.e. starting from the content type up to the body-tag.
     * Takes care that all strings passed from outside
     * are converted to safe HTML by htmlspecialchars.
     *
     * @param string $title $title is the text to be used as title of the page
     * @param string $jsFile path to a java script file to be included, default is "" i.e. no java script file
     * @param bool $autoreload  true: auto reload the page every 5 s, false: not auto reload
     * @return void
     */
    protected function generatePageHeader(string $title = "", string $jsFile = "", bool $autoreload = false):void
    {
        $title = htmlspecialchars($title);
        header("Content-type: text/html; charset=UTF-8");

        echo <<< HTML

        <!DOCTYPE html>
        <html lang="de">  
        <head>
            <meta charset="UTF-8">
        HTML;
        if($autoreload){
            echo "<meta http-equiv=\"refresh\" content=\"10\">";
        }
        if ($jsFile != "") {
            echo "<script src=\"$jsFile\"></script>";
        }
        echo <<< HTML
            <link rel="stylesheet" href="./style/style.css">
            <title>$title</title>
        </head>
        <body>
            <nav>
                <ul>
                    <li><a href="index.php">Startseite</a></li>
                    <li><a href="bestellung.php">Bestellungen</a></li>
                    <li><a href="kunde.php">Kunde</a></li>
                    <li><a href="bäcker.php">Bäcker</a></li>
                    <li><a href="fahrer.php">Fahrer</a></li>
                </ul>
            </nav>
            <header>
                <h1>$title</h1>
            </header>
        HTML;


        // to do: handle all parameters
        // to do: output common beginning of HTML code
    }

    /**
     * Outputs the end of the HTML-file i.e. </body> etc.
	 * @return void
     */
    protected function generatePageFooter():void
    {
        // to do: output common end of HTML code
    
        echo <<< HTML
            <footer>
                <p>Pizza Web APP Fabian Zwinge</p>
                
            </footer>
        </body>
        </html>
        HTML;
    }
    
    /**
     * Processes the data that comes in via GET or POST.
     * If every derived page is supposed to do something common
	 * with submitted data do it here. 
	 * E.g. checking the settings of PHP that
     * influence passing the parameters (e.g. magic_quotes).
	 * @return void
     */
    protected function processReceivedData():void
    {

    }
} // end of class

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >
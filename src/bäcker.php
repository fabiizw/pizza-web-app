<?php declare(strict_types=1);

require_once './Page.php';

class Bäcker extends Page
{
    // to do: declare reference variables for members 
    // representing substructures/blocks

    /**
     * Instantiates members (to be defined above).
     * Calls the constructor of the parent i.e. page class.
     * So, the database connection is established.
     * @throws Exception
     */
    protected function __construct()
    {
        parent::__construct();
        // to do: instantiate members representing substructures/blocks
    }

    /**
     * Cleans up whatever is needed.
     * Calls the destructor of the parent i.e. page class.
     * So, the database connection is closed.
     */
    public function __destruct()
    {
        parent::__destruct();
    }

    /**
     * Fetch all data that is necessary for later output.
     * Data is returned in an array e.g. as associative array.
	 * @return array An array containing the requested data. 
	 * This may be a normal array, an empty array or an associative array.
     */
    protected function getViewData():array
    {
        $arr = [];
        $result = $this->_database->query(
            "SELECT * 
             FROM ordered_article oa, article a 
             WHERE oa.article_id = a.article_id and oa.status < 3"
        );
        if (!$result) {
            throw new Exception("Query failed!");
        }
        while ($row = $result->fetch_assoc()) {
            $arr[] = $row;
        }
       return $arr;

    }

    /**
     * First the required data is fetched and then the HTML is
     * assembled for output. i.e. the header is generated, the content
     * of the page ("view") is inserted and -if available- the content of
     * all views contained is generated.
     * Finally, the footer is added.
	 * @return void
     */
    protected function generateView():void
    {
        $this->generatePageHeader('Bäcker', '', true); //to do: set optional parameters
        
        $data = $this->getViewData();
        
        if (count($data) === 0){
            echo "Keine Bestellungen vorhanden.";
        }
        else {
            foreach ($data as $value) {
                $img = htmlspecialchars($value['picture']);
                $pizza = htmlspecialchars($value['name']);
                $orderId = htmlspecialchars($value['ordering_id']);
                $orderedArticleId = htmlspecialchars($value['ordered_article_id']);
                $status = htmlspecialchars($value['status']);
    
                $checked0 = $status == 0 ? 'checked' : '';
                $checked1 = $status == 1 ? 'checked' : '';
                $checked2 = $status == 2 ? 'checked' : '';
    
                echo <<<HTML
                <div>
                    <p>Bestellung $orderId Pizza $pizza</p>
                    <img src="img/$img" alt="$pizza" width="100">
                    <form action="bäcker.php" method="post">
                        <input type="hidden" name="ordered_article_id" value="$orderedArticleId">
                        <div>
                            <label>
                                <input type="radio" name="status" value="0" $checked0 onchange="this.form.submit()"> Bestellt
                            </label>
                            <label>
                                <input type="radio" name="status" value="1" $checked1 onchange="this.form.submit()"> Im Ofen
                            </label>
                            <label>
                                <input type="radio" name="status" value="2" $checked2 onchange="this.form.submit()"> Fertig
                            </label>
                        </div>
                    </form>
                </div>
                HTML;
            }
        }

        $this->generatePageFooter();
    }

    /**
     * Processes the data that comes via GET or POST.
     * If this page is supposed to do something with submitted
     * data do it here.
	 * @return void
     */
    protected function processReceivedData():void
    {
        parent::processReceivedData();
        // to do: call processReceivedData() for all members

        if (isset($_POST['status']) && isset($_POST['ordered_article_id'])) {
            $status = $this->_database->real_escape_string($_POST['status']);
            $orderedArticleId = $this->_database->real_escape_string($_POST['ordered_article_id']);
            
            $updateStatus = "UPDATE ordered_article 
                             SET status = '$status' 
                             WHERE ordered_article_id = '$orderedArticleId'";

            $this->_database->query($updateStatus);
            
            header('Location: bäcker.php');
            die;
        }
    }

    /**
     * This main-function has the only purpose to create an instance
     * of the class and to get all the things going.
     * I.e. the operations of the class are called to produce
     * the output of the HTML-file.
     * The name "main" is no keyword for php. It is just used to
     * indicate that function as the central starting point.
     * To make it simpler this is a static function. That is you can simply
     * call it without first creating an instance of the class.
	 * @return void
     */
    public static function main():void
    {
        try {
            $page = new Bäcker();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

// This call is starting the creation of the page. 
// That is input is processed and output is created.
Bäcker::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >
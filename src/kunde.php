<?php declare(strict_types=1);

require_once './Page.php';


class Kunde extends Page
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
        session_start();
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
        if (isset($_SESSION['orders'])) {
            $orders = $_SESSION['orders'];
            foreach($orders as $order) {
                if (is_int($order)) {
                    $result = $this->_database->query(
                        "SELECT * 
                         FROM ordering o
                         JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
                         JOIN article a on a.article_id = oa.article_id 
                         WHERE o.ordering_id = $order"  
                    );   
                } 
            }   
                    
            if (!$result) {
                throw new Exception("Query failed!");
            }
            while ($row = $result->fetch_assoc()) {
                $arr[$row['ordering_id']][] = $row;
            }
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
        $this->generatePageHeader('Kunde', './scripts/statusUpdate.js', true); //to do: set optional parameters
      
        $data = $this->getViewData();

        if (count($data) === 0){
            echo "Keine Bestellungen vorhanden.";
        }
        else {

            foreach ($data as $orderId => $orderItems) {
                echo <<<HTML
                <h2>Bestellung $orderId</h2>
                <section class="bestellung-liste">
                HTML;
                foreach ($orderItems as $item) {
                    $img = htmlspecialchars($item['picture']);
                    $pizza = htmlspecialchars($item['name']);
                    $status = htmlspecialchars($item['status']);

                    if ($status == 0) {
                        $status = "Bestellt";
                    } else if ($status == 1) {
                        $status = "Im Ofen";
                    } else if ($status == 2) {
                        $status = "Fertig";
                    } else if ($status == 3) {
                        $status = "Unterwegs";
                    } else if ($status == 4) {
                        $status = "Geliefert";
                    }

                    echo <<<HTML
                    <div class="bestellung-item">
                        <h3>$pizza</h3>
                        <img src="img/$img" alt="$pizza" width="100">
                        <p>Status: $status</p>
                    </div>
                    HTML;
                }
                echo "</section>";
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
            $page = new Kunde();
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
Kunde::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >
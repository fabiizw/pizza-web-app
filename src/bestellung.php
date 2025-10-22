<?php declare(strict_types=1);

require_once './Page.php';

class Bestellung extends Page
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
        $result = $this->_database->query(
            "SELECT * 
             FROM article a"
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
        $this->generatePageHeader('Bestellungen', './scripts/bestellung.js'); //to do: set optional parameters
       
        $data = $this->getViewData();

        echo <<<HTML
            <div class="speisekarte">
            <div class="warenkorb-icon" id="cartIcon">
            <img src="img/warenkorb.png" alt="Warenkorb">
            </div>
            <div class="warenkorb-inhalt" id="cartContent">
                <form action="bestellung.php" method="post" onsubmit="selectAllCartItems()">
                    <h3>Warenkorb</h3>
                    <select name="cart[]" id="cart" multiple>
                    </select>
                    <div>
                        <button type="button" id="deleteOne" onclick="removeProductFromCart()">Auswahl entfernen</button>
                        <button type="button" id="deleteAll" onclick="removeAllProductsFromCart()">Warenkorb leeren</button>
                    </div>
                    <p>Preis: </p>
                    <p id="cartPrice">0 €</p>
                        <input type="text" id="addressInput" name="address" value="" placeholder="Ihre Adresse"><br>
                    <div>
                    <button type="submit" id="orderButton" disabled>Bestellen</button>
                    </div>
                </form>
            </div>
            <h2>Speisekarte</h2>
            <div class="pizza-list">
        HTML;

        foreach ($data as $value) {
            $img = htmlspecialchars($value['picture']);
            $pizza = htmlspecialchars($value['name']);
            $price = htmlspecialchars($value['price']);
            $articleId = htmlspecialchars($value['article_id']);
    
            echo <<<HTML
            <div class="pizza-item">
                <img src="img/$img" alt="$pizza" width="100" onclick="addProductToCart(this)" data-price=$price data-pizza=$pizza data-articleid=$articleId>
                <p>$pizza</p>
                <p>Price: {$price}€</p>
            </div>
            HTML;
        }
        
        echo <<< HTML
            </div>
            </div> 
        HTML;
        
        $this->generatePageFooter();
    }

    /**
     * Processes the data that comes via GET or POST.
     * If this page is supposed to do something with submitted
     * data do it here.
	 * @return void
     */
    protected function processReceivedData(): void
    {
        parent::processReceivedData();
        // to do: call processReceivedData() for all members

        if (isset($_POST['cart']) && isset($_POST['address'])) {
            $cart = $_POST['cart'];
            $address = $this->_database->real_escape_string($_POST['address']);
            
            $insertOrdering = "INSERT INTO ordering (address) 
                               VALUES ('$address')";
            
            $success = $this->_database->query($insertOrdering);
            if ($success) {
                $orderingId = $this->_database->insert_id;
                foreach ($cart as $articleId) {
                    $article_id = $this->_database->real_escape_string($articleId);
                    $insertOrderingArticle = "INSERT INTO ordered_article (ordering_id, article_id, status)
                                              VALUES ('$orderingId', '$articleId', 0)";
                    $this->_database->query($insertOrderingArticle);
                }
            }
            $orders = $_SESSION["orders"] ?? [];
            $orders[] = $orderingId;
            $_SESSION["orders"] = $orders;
            header('Location: kunde.php');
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
            $page = new Bestellung();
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

// This is a comment added as per the user's request

Bestellung::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >
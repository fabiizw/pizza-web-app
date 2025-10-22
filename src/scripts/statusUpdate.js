function process(jsonString) {
    let data;
    if (typeof jsonString === 'string') {
        try {
            data = JSON.parse(jsonString);
        } catch (e) {
            console.error("Invalid JSON string");
            return;
        }
    } else {
        data = jsonString;
    }

    data.forEach(order => {
        updateStatusLine(order);
    });
}

function updateStatusLine(order) {
    const statusElement = document.getElementById(`status-${order.ordered_article_id}`);
    if (statusElement) {
        let statusText;
        switch (order.status) {
            case "0":
                statusText = "Bestellt";
                break;
            case "1":
                statusText = "Im Ofen";
                break;
            case "2":
                statusText = "Fertig";
                break;
            case "3":
                statusText = "Unterwegs";
                break;
            case "4":
                statusText = "Geliefert";
                break;
            default:
                statusText = "Unbekannt";
        }
        statusElement.innerText = `Status: ${statusText}`;
    }
}

// request als globale Variable anlegen (haesslich, aber bequem)
var request = new XMLHttpRequest(); 

function requestData() { // fordert die Daten asynchron an
request.open("GET", "KundenStatus.php"); // URL für HTTP-GET
request.onreadystatechange = processData; //Callback-Handler zuordnen
request.send(null); // Request abschicken
}

function processData() {
 if(request.readyState == 4) { // Uebertragung = DONE
    if (request.status == 200) {   // HTTP-Status = OK
      if(request.responseText != null) 
        process(request.responseText);// Daten verarbeiten
      else console.error ("Dokument ist leer");        
    } 
    else console.error ("Uebertragung fehlgeschlagen");
 } else ;          // Uebertragung laeuft noch
}

window.onload = window.setInterval(requestData, 2000);
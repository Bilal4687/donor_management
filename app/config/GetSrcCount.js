function loadDoc() {
    setInterval(function () {
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                // Parse the JSON respons
                var response = JSON.parse(this.responseText);
                
                    var isServiceRequestTabActive = document.querySelector('.nav-item a[href="service-request.php"]').classList.contains('active');
                    var badgeClass = isServiceRequestTabActive ? 'badge-dark' : 'badge-warning';
                if(response.serviceRequestCount == 0){
                    var content = '<span></span>';
                }else{
                    var content = '<span class="badge ' + badgeClass + ' right">' + response.serviceRequestCount + '</span>';
                }
                document.getElementById("GetSrqCount").innerHTML = content;
            }
        };
        xhttp.open("GET", "GetSrqCount.php", true);
        xhttp.send();
    }, 1000);
}

loadDoc();
var doctors = [];

function loadDoctors() {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                document.getElementById("doctorsTable").innerHTML = "<tr><td colspan='5'>" + data.error + "</td></tr>";
                return;
            }

            doctors = data;
            showDoctors();
        }
    };

    xhttp.open("GET", "../Controller/doctorsJson.php", true);
    xhttp.send();
}

function showDoctors() {
    var search = document.getElementById("doctorSearch").value.toLowerCase();
    var rows = "";

    for (var i = 0; i < doctors.length; i++) {
        var d = doctors[i];
        var text = (d.name + " " + d.specialization).toLowerCase();

        if (text.indexOf(search) != -1) {
            rows = rows + "<tr>" +
                "<td>" + d.name + "</td>" +
                "<td>" + d.specialization + "</td>" +
                "<td>" + d.days + "</td>" +
                "<td>" + d.fee + "</td>" +
                "<td><a class='book-link' href='#book' onclick='chooseDoctor(" + d.id + ")'>Book</a></td>" +
                "</tr>";
        }
    }

    if (rows == "") {
        rows = "<tr><td colspan='5'>No doctors found</td></tr>";
    }

    document.getElementById("doctorsTable").innerHTML = rows;
}

function chooseDoctor(id) {
    document.getElementById("doctor").value = id;
}

var appointments = [];

function loadAppointments() {
    var status = document.getElementById("statusFilter").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            var rows = "";

            if (data.error) {
                document.getElementById("appointmentTable").innerHTML = "<tr><td colspan='8'>" + data.error + "</td></tr>";
                return;
            }

            appointments = data;

            for (var i = 0; i < appointments.length; i++) {
                var a = appointments[i];

                var change = "-";
                if (a.status == "Pending" || a.status == "Approved") {
                    change = "<form method='post' action='doctor.php'>" +
                        "<input type='hidden' name='appointment_id' value='" + a.id + "'>" +
                        "<select name='status'>" +
                        makeOption("Pending", a.status) +
                        makeOption("Approved", a.status) +
                        makeOption("Completed", a.status) +
                        "</select> " +
                        "<input type='submit' name='update_status' value='Update'>" +
                        "</form>";
                }

                var prescribe = "-";
                if (a.status == "Approved" || a.status == "Completed") {
                    prescribe = "<button type='button' onclick='openPrescription(" + i + ")'>Prescribe</button>";
                }

                rows = rows + "<tr>" +
                    "<td>" + a.id + "</td>" +
                    "<td>" + a.patient + "</td>" +
                    "<td>" + a.date + "</td>" +
                    "<td>" + a.time + "</td>" +
                    "<td><span class='status " + a.status + "'>" + a.status + "</span></td>" +
                    "<td>" + change + "</td>" +
                    "<td><button type='button' onclick='viewPatient(" + a.id + ")'>View</button></td>" +
                    "<td>" + prescribe + "</td>" +
                    "</tr>";
            }

            if (rows == "") {
                rows = "<tr><td colspan='8'>No appointments found.</td></tr>";
            }

            document.getElementById("appointmentTable").innerHTML = rows;
        }
    };

    xhttp.open("GET", "../Controller/appointmentsJson.php?status=" + status, true);
    xhttp.send();
}

function makeOption(value, currentStatus) {
    if (value == currentStatus) {
        return "<option value='" + value + "' selected>" + value + "</option>";
    }
    return "<option value='" + value + "'>" + value + "</option>";
}

function viewPatient(id) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);

            if (data.error) {
                alert(data.error);
                return;
            }

            document.getElementById("pAppointment").innerHTML = data.id;
            document.getElementById("pName").innerHTML = data.name;
            document.getElementById("pEmail").innerHTML = data.email;
            document.getElementById("pPhone").innerHTML = data.phone;
            document.getElementById("pAge").innerHTML = data.age;
            document.getElementById("pGender").innerHTML = data.gender;
            document.getElementById("pReason").innerHTML = data.reason;

            document.getElementById("patientBox").style.display = "block";
        }
    };

    xhttp.open("GET", "../Controller/patientJson.php?id=" + id, true);
    xhttp.send();
}

function hidePatient() {
    document.getElementById("patientBox").style.display = "none";
}

function openPrescription(index) {
    var a = appointments[index];

    document.getElementById("appointmentId").value = a.id;
    document.getElementById("prescriptionFor").innerHTML = a.patient;
    document.getElementById("medicine").value = "";
    document.getElementById("quantity").value = "";
    document.getElementById("date").value = "";
    document.getElementById("advice").value = "";

    document.getElementById("prescriptionBox").style.display = "block";
}

function hidePrescription() {
    document.getElementById("prescriptionBox").style.display = "none";
}

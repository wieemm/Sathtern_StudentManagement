
function searchStudents() {

    var input = document.getElementById("searchInput");

    var filter = input.value.toLowerCase();

    var table = document.getElementById("studentsTable");

    var rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");


    for (var i = 0; i < rows.length; i++) {

        var rowText = rows[i].textContent.toLowerCase();

        if (rowText.indexOf(filter) > -1) {

            rows[i].style.display = "";

        } else {

            rows[i].style.display = "none";

        }
    }
}
function toggleProfileMenu() {

    var menu = document.getElementById("profileDropdown");

    menu.classList.toggle("show");
}
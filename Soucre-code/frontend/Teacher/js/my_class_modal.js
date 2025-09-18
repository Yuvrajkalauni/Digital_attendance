document.addEventListener("DOMContentLoaded", function() {
// Get the modal
    var modal = document.getElementById("addStudents");
    var modal2 = document.getElementById("removeStudents");

// Get the button that opens the modal
    var btn = document.getElementById("addBtn");
    var btn4 = document.getElementById("removeBtn");

// Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close-button")[0];
    var span2 = document.getElementsByClassName("close-button2")[0];
    var btn2 = document.getElementById("cancel-btn");
    var btn3 = document.getElementById("confirm-btn");
    var btn5 = document.getElementById("cancel-btn2");
    var btn6 = document.getElementById("confirm-btn2");

// When the user clicks on the button, open the modal
    btn.onclick = function () {
        modal.style.display = "block";
    }
    btn4.onclick = function () {
        modal2.style.display = "block";
    }

// When the user clicks on <span> (x), close the modal
    span.onclick = function () {
        modal.style.display = "none";
    }
    span2.onclick = function () {
        modal2.style.display = "none";
    }
    btn2.onclick = function () {
        modal.style.display = "none";
    }
    btn3.onclick = function () {
        modal.style.display = "none";
    }
    btn5.onclick = function () {
        modal2.style.display = "none";
    }
    btn6.onclick = function () {
        modal2.style.display = "none";
    }

// When the user clicks anywhere outside of the modal, close it
    window.onclick = function (event) {
        if (event.target === modal || event.target === modal2) {
            modal.style.display = "none";
            modal2.style.display = "none";
        }
    }
});
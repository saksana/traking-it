


function validateForm() {
    var username = document.forms["loginForm"]["username"].value;
    var password = document.forms["loginForm"]["password"].value;

    if (username == "" && password == "") {
        document.getElementById("username").classList.add("err");
        document.getElementById("password").classList.add("err");
        return false;

    } else if (username == "") {
        document.getElementById("username").classList.add("err");
        return false;

    } else if (password == "") {
        document.getElementById("password").classList.add("err");
        //document.getElementById("password").focus();
        return false;
        

    }
}

function clearErr(name) {
    if (name == "username") {
        document.getElementById("username").classList.remove("err");
    } else {
        document.getElementById("password").classList.remove("err");
    }
}
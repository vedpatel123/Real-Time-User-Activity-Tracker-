function getCookie(name) {
    let cookies = document.cookie.split("; ");
    for (let i = 0; i < cookies.length; i++) {
        let parts = cookies[i].split("=");
        if (parts[0] === name) {
            return parts[1];
        }
    }
    return null;
}

window.onload = function () {

    let page = getCookie("lastPage");
    let visitTime = getCookie("lastVisit");

    if (page && visitTime) {
        document.getElementById("activity").innerHTML =
            "Last Visited Page: <b>" + page + "</b><br>" +
            "Visit Time: <b>" + visitTime + "</b>";
    } else {
        document.getElementById("activity").innerHTML =
            "No previous activity found.";
    }

    // Live clock
    setInterval(function() {
        let now = new Date();
        document.getElementById("liveClock").innerText =
            now.toLocaleTimeString();
    }, 1000);
};

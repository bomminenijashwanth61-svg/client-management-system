// 🔍 Search Function
$(document).ready(function () {

    $("#search").on("keyup", function () {
        var value = $(this).val().toLowerCase();

        $("#clientTable tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

});


// 🌙 Dark Mode Toggle
function toggleDark() {
    document.body.classList.toggle("dark");
}


// 🔔 Notification
document.addEventListener("DOMContentLoaded", function () {
    let notify = document.getElementById("notify");

    if (notify) {
        notify.onclick = function () {
            alert("System running perfectly 🚀");
        };
    }
});


// 📊 Chart (Client Count)
document.addEventListener("DOMContentLoaded", function () {

    let ctx = document.getElementById('myChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Clients'],
                datasets: [{
                    label: 'Total Clients',
                    data: [totalClients], // comes from PHP
                    borderWidth: 1
                }]
            }
        });
    }

});
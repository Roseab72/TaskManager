//Shows user's local date
let date = document.getElementById("js-date");
let now = new Date();
let clearForm = document.getElementById("clear-form");

let dateParts = {
    weekday: "long",
    month: "long",
    day: "numeric"
};

date.innerText = now.toLocaleDateString('en-US', dateParts);

if(clearForm) {
    clearForm.addEventListener("submit", function(e) {
    let confirmed = confirm("Are you sure you want to DELETE ALL tasks?");
    if(!confirmed) {
    e.preventDefault();
    }
    });
}
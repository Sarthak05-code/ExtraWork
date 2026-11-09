document.getElementById("btn").addEventListener("click", function () {
  let name = document.getElementById("name").value.trim(); // String method: trim()

  if (name === "") {
    alert("Please enter your name!"); // alert()
    return;
  }

  // String methods: toLowerCase(), charAt(), slice(), toUpperCase()
  name = name.charAt(0).toUpperCase() + name.slice(1).toLowerCase();

  // DOM manipulation
  document.getElementById("title").textContent = "Welcome!";
  const msg = document.getElementById("message");
  msg.textContent =
    "Hello, " + name + "! Your name has " + name.length + " letters.";
  msg.style.color = "green";

  const li = document.createElement("li");
  li.textContent = "Name in capitals: " + name.toUpperCase();
  document.getElementById("info").appendChild(li);

  // confirm() and prompt()
  if (confirm("Do you want to tell us your favourite colour?")) {
    const colour = prompt("Enter your favourite colour:", "blue");
    if (colour) document.body.style.backgroundColor = colour;
  }
});

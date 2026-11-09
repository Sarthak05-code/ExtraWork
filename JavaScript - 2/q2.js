// User-defined functions
function add(a, b) { return a + b; }
function subtract(a, b) { return a - b; }
function multiply(a, b) { return a * b; }
function divide(a, b) { return b !== 0 ? a / b : "Cannot divide by zero"; }

console.log("Add:", add(10, 5));
console.log("Subtract:", subtract(10, 5));
console.log("Multiply:", multiply(10, 5));
console.log("Divide:", divide(10, 5));

// Math object
console.log("sqrt(49):", Math.sqrt(49));
console.log("pow(2, 8):", Math.pow(2, 8));
console.log("random():", Math.random());
console.log("Random 1-100:", Math.floor(Math.random() * 100) + 1);

// Date object
const now = new Date();
console.log("Date:", now.toDateString());
console.log("Time:", now.toLocaleTimeString());
console.log("Year:", now.getFullYear(), "| Month:", now.getMonth() + 1, "| Day:", now.getDate());
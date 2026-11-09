// 1D array: marks of five students
const marks = [78, 85, 92, 67, 88];
let total = 0;

marks.forEach((m, i) => {
  console.log(`Student ${i + 1}: ${m}`);
  total += m;
});
console.log("Average marks:", (total / marks.length).toFixed(2));

// 2D array: [name, subject1, subject2, subject3]
const students = [
  ["Asha", 78, 85, 90],
  ["Bikash", 67, 72, 80],
  ["Sita", 92, 88, 95],
  ["Ram", 55, 60, 70],
  ["Gita", 88, 91, 84],
];

console.log("\nMarks Table:");
console.table(students.map(s => ({ Name: s[0], Maths: s[1], Science: s[2], English: s[3] })));
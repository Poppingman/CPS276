/*
  Assignment 10 — CPS276 Gradebook on the page
  Chapter 12: DOM, events, forms, JSON

  Fill in the functions and event listeners.
  Show results on the page. Do not use console.log, Fetch, or PHP.
*/

const students = [
  { name: "Ava Chen", email: "  Ava.Chen@WCCNet.edu ", score: 94 },
  { name: "Ben Ortiz", email: "BEN.ORTIZ@wccnet.edu", score: 81 },
  { name: "Cara Singh", email: "  cara.singh@WCCNET.EDU", score: 73 },
  { name: "Drew Patel", email: " drew.patel@wccnet.edu ", score: 66 },
  { name: "Elena Brooks", email: "ELENA.BROOKS@WCCNet.edu", score: 88 }
];

const studentForm = document.querySelector("#studentForm");
const nameInput = document.querySelector("#nameInput");
const emailInput = document.querySelector("#emailInput");
const scoreInput = document.querySelector("#scoreInput");
const formError = document.querySelector("#formError");
const filterSelect = document.querySelector("#filterSelect");
const studentTableBody = document.querySelector("#studentTableBody");
const averageDisplay = document.querySelector("#averageDisplay");
const passedDisplay = document.querySelector("#passedDisplay");
const failedDisplay = document.querySelector("#failedDisplay");
const jsonPreview = document.querySelector("#jsonPreview");

function cleanEmail(rawEmail) {
  // return the email after trim() and toLowerCase()

  return rawEmail.trim().toLowerCase();
}

function letterGrade(score) {
  // return "A", "B", "C", or "F"
   if (score >= 90){
    return "A";
  }
  else if (score >= 80) {
    return "B"
  }
  else if (score >= 70) {
    return "C"
  }
  else   {
    return "F"
  }
}

function statusLabel(score) {
  // return "pass" or "fail"
   if (score >= 70){
    return "pass"
  } 
  
  else{
    return "fail"
  }
}

function classAverage(list) {
  // return the average score as a number
  let total = 0;

  for (const student of list){
    total += student.score;
  }

  return total / list.length;
}

function getFilteredStudents(list, filterValue) {
  // "pass", "fail", or the full list

  if (filterValue === "pass"){
    return list.filter(student => student.score >= 70)
  }
  else if (filterValue === "fail"){
    return list.filter(student => student.score < 70)
  }
  else {
    return list;
  }




}

function addStudentRow(student) {
  // create a tr with td cells
  // use textContent for name, email, and score
  // use badge elements for grade and status
  // append the row to studentTableBody

  const row = document.createElement("tr");
  const nameCell = document.createElement("td");
  nameCell.textContent =student.name;
  row.append(nameCell);

  const emailCell = document.createElement("td");
  emailCell.textContent = cleanEmail(student.email);
  row.append(emailCell);

  const scoreCell = document.createElement("td");
  scoreCell.textContent = student.score;
  row.append(scoreCell);

  const gradeCell = document.createElement("td");
  const gradeBadge = document.createElement("span");

  gradeBadge.textContent = letterGrade(student.score);

  if (student.score >= 90) {
    gradeBadge.className = "badge text-bg-success";
  }
  else if (student.score >= 80){
    gradeBadge.className = "badge text-bg-primary";
  }
  else if (student.score >= 70){
    gradeBadge.className = "badge text-bg-warning";

  }
  else {
    gradeBadge.className = "badge text-bg-danger";
  }

  gradeCell.append(gradeBadge);
  row.append(gradeCell);


  const statusCell = document.createElement("td");
  const statusBadge = document.createElement("span");

  statusBadge.textContent = statusLabel(student.score);
  
  
  if (statusLabel(student.score) === "pass") {
    statusBadge.className = "badge text-bg-success";
  }
  else {
      statusBadge.className = "badge text-bg-danger";
  }

  statusCell.append(statusBadge);
  row.append(statusCell);
  studentTableBody.append(row);

}

function updateSummary(list) {
  // averageDisplay: one decimal place
  // passedDisplay and failedDisplay: counts from the full roster
  averageDisplay.textContent = classAverage(list).toFixed(1);

  passedDisplay.textContent = list.filter(student => student.score >= 70).length;


  failedDisplay.textContent =list.filter(student => student.score < 70).length;

}

function updateJson(list) {
  // jsonPreview.textContent = JSON.stringify(list, null, 2)
  jsonPreview.textContent = JSON.stringify(list, null, 2)
}

function renderGradebook() {
  // clear studentTableBody
  // add a row for each filtered student
  // updateSummary(students)
  // updateJson(students)


  studentTableBody.replaceChildren();
  const filteredStudents =getFilteredStudents(students, filterSelect.value);

  for (const student  of filteredStudents){
    addStudentRow(student);
  }


  updateSummary(students);
  updateJson(students);




}

studentForm.addEventListener("submit", (event) => {
  // prevent the page from reloading
  // clear old errors
  // validate name, email, and score
  // push a new student object
  // clear the inputs
  // renderGradebook()


  event.preventDefault();
  formError.textContent = "";

  const name = nameInput.value.trim();
  const email = emailInput.value.trim();
  const score = Number(scoreInput.value);

  if (name === "") {
    formError.textContent = "Please enter a name.";
    return;
  } 

  if (email === "" || !email.includes("@")){
    formError.textContent = "Please enter a email that have a @.";
    return;
  }

  if (scoreInput.value.trim() === "" || Number.isNaN(score) || score < 0 || score > 100){
    formError.textContent = "Please enter a score from 0 to 100.";
    return;
  }


  students.push({
    name: name,
    email: email,
    score: score});

    nameInput.value = "";
    emailInput.value = "";
    scoreInput.value = "";

    renderGradebook();

});

filterSelect.addEventListener("change", () => {
  // redraw the table for the selected filter
  renderGradebook();
});

renderGradebook();

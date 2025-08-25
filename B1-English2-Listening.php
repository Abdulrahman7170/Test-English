<!-- klaar met deze pagin  -->
 
<?php
session_start();
$title = "B1 Listening Test";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?>

<body>
  <div class="container-training">
    <h1>B1 Listening Test</h1>
    <p>Listen to six people share their personal work experiences, and for questions 1 to 6, choose the correct answer.</p>

    <video width="100%" controls>
      <source src="video/B1-Listening-Test-2.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1.James...</p>
        <label><input type="radio" name="q1" value="has recently been promoted."> has recently been promoted.</label>
        <label><input type="radio" name="q1" value="isn't very happy about his job."> isn't very happy about his job.</label>
        <label><input type="radio" name="q1" value="wants to have more responsibility."> wants to have more responsibility.</label>
      </div>

      <div class="question">
        <p>2.Linda...</p>
        <label><input type="radio" name="q2" value="worked in a car dealership as a graphic designer.">worked in a car dealership as a graphic designer.</label>
        <label><input type="radio" name="q2" value="likes her new boss.">likes her new boss.</label>
        <label><input type="radio" name="q2" value="Because he needs a good mark in German."> Because he needs a good mark in German.</label>
      </div>

      <div class="question">
        <p>3.Carlos...</p>
        <label><input type="radio" name="q3" value="wants to keep working in a bank but more hours."> wants to keep working in a bank but more hours.</label>
        <label><input type="radio" name="q3" value="is working two jobs."> is working two jobs.</label>
        <label><input type="radio" name="q3" value="has just got a full-time job."> has just got a full-time job.</label>
      </div>

      <div class="question">
        <p>4. Emily...</p>
        <label><input type="radio" name="q4" value="decided to quit her last job."> decided to quit her last job.</label>
        <label><input type="radio" name="q4" value="would like to get a part-time job."> would like to get a part-time job.</label>
        <label><input type="radio" name="q4" value="is studying."> is studying.</label>
      </div>

      <div class="question">
        <p>5.Nadia...</p>
        <label><input type="radio" name="q5" value="is working as a nurse."> is working as a nurse.</label>
        <label><input type="radio" name="q5" value="has retired to help her daughter."> has retired to help her daughter.</label>
        <label><input type="radio" name="q5" value="is not sure about retiring."> is not sure about retiring.</label>
      </div>

      <div class="question">
        <p>6. Ben...</p>
        <label><input type="radio" name="q6" value="would like to work on different projects.">would like to work on different projects.</label>
        <label><input type="radio" name="q6" value="doesn't like working overtime.">doesn't like working overtime.</label>
        <label><input type="radio" name="q6" value="would like to be self-employed someday.">would like to be self-employed someday.</label>
      </div>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
  function checkAnswers() {
    const questions = {
      q1: {
        answer: "wants to have more responsibility.",
        explanation: "➪ James mentioned applying for a promotion, which indicates he is seeking more responsibility in his career."
      },
      q2: {
        answer: "likes her new boss.",
        explanation: "➪ Linda mentioned that she likes her new boss and enjoys her current work environment."
      },
      q3: {
        answer: "wants to keep working in a bank but more hours.",
        explanation: "➪ Carlos is currently working part-time at a bank and studying for qualifications to get a full-time position."
      },
      q4: {
        answer: "is studying.",
        explanation: "➪ Emily is taking online courses to gain new qualifications while in between jobs."
      },
      q5: {
        answer: "is working as a nurse.",
        explanation: "➪ Nadia is still working as a nurse but is planning to retire next year to spend more time with her family."
      },
      q6: {
        answer: "would like to be self-employed someday.",
        explanation: "➪ Ben expressed interest in eventually starting his own construction business."
      }
    };

    let score = 0;
    let total = 6;
    let resultHTML = "<h2>Your Results:</h2><ul>";

    for (let i = 1; i <= total; i++) {
      const questionKey = "q" + i;
      const selected = document.querySelector(`input[name="${questionKey}"]:checked`);
      const userAnswer = selected ? selected.value : "No answer";
      const correct = questions[questionKey].answer;

      if (userAnswer === correct) {
        score++;
        resultHTML += `<li>Question ${i}: ✅ Correct</li>`;
      } else {
        resultHTML += `<li>Question ${i}: ❌ Incorrect (your answer: <strong>${userAnswer}</strong>, correct: <strong>${correct}</strong>)<br>${questions[questionKey].explanation}</li>`;
      }
    }

    resultHTML += `</ul><p><strong>Score: ${score} / ${total}</strong></p>`;
    document.getElementById("result").innerHTML = resultHTML;

    fetch("score_opslaan.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: "B1 Listening Test",
    subject: "English Listening",
    score: score,
    date: new Date().toISOString().split('T')[0]
  })
})
.then(response => response.text())
.then(data => console.log("Score opgeslagen:", data))
.catch(error => console.error("Fout bij verzenden:", error));

  }
</script>
<?php HTMLfooter(); ?>

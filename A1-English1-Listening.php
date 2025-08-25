<!-- klaar met deze pagin  -->
 
<?php
session_start();
$title = "A1 Listening Test";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?> 

<body>
  <div class="container-training">
    <h1>A1 Listening Test</h1>
    <p>Listen to five people talking about how often they do some activities and choose the correct answers.</p>

    <video class="video" controls>
      <source src="video/A1-Listening-Test-1.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1. Brian goes shopping for food.</p>
        <label><input type="radio" name="q1" value="Twice a week"> Twice a week</label>
        <label><input type="radio" name="q1" value="Every weekend"> Every weekend</label>
        <label><input type="radio" name="q1" value="Once a week"> Once a week</label>
      </div>

      <div class="question">
        <p>2. Brian goes shopping for clothes.</p>
        <label><input type="radio" name="q2" value="Rarely"> Rarely</label>
        <label><input type="radio" name="q2" value="Often"> Often</label>
        <label><input type="radio" name="q2" value="Never"> Never</label>
      </div>

      <div class="question">
        <p>3. Oliver plays football.</p>
        <label><input type="radio" name="q3" value="Once a week"> Once a week</label>
        <label><input type="radio" name="q3" value="Every weekend"> Every weekend</label>
        <label><input type="radio" name="q3" value="Never"> Never</label>
      </div>

      <div class="question">
        <p>4. Emily has coffee.</p>
        <label><input type="radio" name="q4" value="Every weekend"> Every weekend</label>
        <label><input type="radio" name="q4" value="Twice a day"> Twice a day</label>
        <label><input type="radio" name="q4" value="Twice a month"> Twice a month</label>
      </div>

      <div class="question">
        <p>5. Emily has tea.</p>
        <label><input type="radio" name="q5" value="Often"> Often</label>
        <label><input type="radio" name="q5" value="Never"> Never</label>
        <label><input type="radio" name="q5" value="Hardly ever"> Hardly ever</label>
      </div>

      <div class="question">
        <p>6. George calls his mum.</p>
        <label><input type="radio" name="q6" value="Rarely"> Rarely</label>
        <label><input type="radio" name="q6" value="Sometimes"> Sometimes</label>
        <label><input type="radio" name="q6" value="Always"> Always</label>
      </div>

      <div class="question">
        <p>7. George's mother calls George.</p>
        <label><input type="radio" name="q7" value="Once a week"> Once a week</label>
        <label><input type="radio" name="q7" value="Every day"> Every day</label>
        <label><input type="radio" name="q7" value="Three or four times a week"> Three or four times a week</label>
      </div>

      <div class="question">
        <p>8. Lucy eats out.</p>
        <label><input type="radio" name="q8" value="Once a week"> Once a week</label>
        <label><input type="radio" name="q8" value="Twice a week"> Twice a week</label>
        <label><input type="radio" name="q8" value="Three times a week"> Three times a week</label>
      </div>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: { answer: "Once a week", explanation: "➪ Brian goes shopping for food once a week, on Monday or Tuesday." },
        q2: { answer: "Rarely", explanation: "➪ Brian mentions that he hardly ever buys clothes, only when necessary." },
        q3: { answer: "Once a week", explanation: "➪ Oliver enjoys playing football with his friends every Friday evening." },
        q4: { answer: "Twice a day", explanation: "➪ Emily has one coffee every day before work and another one during her work break.." },
        q5: { answer: "Hardly ever", explanation: "➪ Emily prefers coffee and only has tea about twice a month." },
        q6: { answer: "Rarely", explanation: "➪ George says he hardly ever calls his mum because she usually calls him." },
        q7: { answer: "Every day", explanation: "➪ She calls him daily, sometimes even twice a day." },
        q8: { answer: "Three times a week", explanation: "➪ Lucy eats out every weekend and also goes to a cheap restaurant near her work twice during the week."},
      };

      let score = 0;
      let total = 8;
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
    name: "A1 Listening Test",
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
</body>

</html>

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
    <p>Listen to five people talk about their lives and choose the correct answers.</p>

    <video class="video" controls>
      <source src="video/A1-Listening-Test-3.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1. Who owns a business?</p>
        <select name="q1" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>2. Who works with family?</p>
        <select name="q2" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>3. Who moved to a different country?</p>
        <select name="q3" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>4. Who wants to have children?</p>
        <select name="q4" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>5. Who likes nature?</p>
        <select name="q5" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>6. Who has children?</p>
        <select name="q6" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>7. Who moved a lot as a child?</p>
        <select name="q7" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <div class="question">
        <p>8. Who loves travelling?</p>
        <select name="q8" required>
          <option value="">- Please select -</option>
          <option value="James">James</option>
          <option value="Linda">Linda</option>
          <option value="Carlos">Carlos</option>
          <option value="Sophie">Sophie</option>
          <option value="Emily">Emily</option>
        </select>
      </div>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: { answer: "Linda", explanation: "➪ Linda owns a small bookstore and café." },
        q2: { answer: "Emily", explanation: "➪ Emily works at the same police station as her dad." },
        q3: { answer: "Carlos", explanation: "➪ Carlos moved from Mexico to Canada." },
        q4: { answer: "Emily", explanation: "➪ Emily and her husband, Mark, hope to be parents soon." },
        q5: { answer: "Carlos", explanation: "➪ Carlos and his partner, Emma, like to explore nature in Canada." },
        q6: { answer: "James", explanation: "➪ James has two children, Emily and Jack." },
        q7: { answer: "Sophie", explanation: "➪ Sophie moved a lot as a child due to her dad's job." },
        q8: { answer: "Linda", explanation: "➪ Linda and her husband, Tom, love travelling and have visited over 30 countries together." }
      };

      let score = 0;
      let total = 8;
      let resultHTML = "<h2>Your Results:</h2><ul>";

      for (let i = 1; i <= total; i++) {
        const question = "q" + i;
        const selected = document.querySelector(`select[name="${question}"]`);
        const userAnswer = selected.value;

        if (userAnswer === "") {
          alert("Please answer all the questions before checking your answers.");
          return;
        }

        if (userAnswer === questions[question].answer) {
          score++;
          resultHTML += `<li>Question ${i}: ✅ Correct — ${questions[question].explanation}</li>`;
        } else {
          resultHTML += `<li>Question ${i}: ❌ Incorrect (your answer: ${userAnswer})<br><span>${questions[question].explanation}</span></li>`;
        }
      }

      resultHTML += `</ul><p><strong>Score: ${score} / ${total}</strong></p>`;
      document.getElementById("result").innerHTML = resultHTML;
    }

    function restartQuiz() {
      document.getElementById("quizForm").reset();
      document.getElementById("result").innerHTML = "";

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

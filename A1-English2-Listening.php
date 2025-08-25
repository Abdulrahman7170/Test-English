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
    <p>Listen to two people talking about what they are doing and choose the correct answers.</p>

    <video class="video" controls>
      <source src="video/A1-Listening-Test-2.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1. What is Jack’s dad doing?</p>
        <label><input type="radio" name="q1" value="He’s listening to music."> He’s listening to music.</label>
        <label><input type="radio" name="q1" value="He’s repairing his car."> He’s repairing his car.</label>
        <label><input type="radio" name="q1" value="He’s learning a language."> He’s learning a language.</label>
      </div>

      <div class="question">
        <p>2. What is Jack’s mum doing?</p>
        <label><input type="radio" name="q2" value="She’s listening to music."> She’s listening to music.</label>
        <label><input type="radio" name="q2" value="She’s washing their car."> She’s washing their car.</label>
        <label><input type="radio" name="q2" value="She’s learning a language."> She’s learning a language.</label>
      </div>

      <div class="question">
        <p>3. What is Emily doing?</p>
        <label><input type="radio" name="q3" value="She’s doing homework."> She’s doing homework.</label>
        <label><input type="radio" name="q3" value="She’s laughing."> She’s laughing.</label>
        <label><input type="radio" name="q3" value="She’s watching sports."> She’s watching sports.</label>
      </div>

      <div class="question">
        <p>4. What is Daniel doing?</p>
        <label><input type="radio" name="q4" value="He’s doing homework."> He’s doing homework.</label>
        <label><input type="radio" name="q4" value="He’s on the internet."> He’s on the internet.</label>
        <label><input type="radio" name="q4" value="He’s cooking."> He’s cooking.</label>
      </div>

      <div class="question">
        <p>5. What is Anna doing?</p>
        <label><input type="radio" name="q5" value="She’s gardening."> She’s gardening.</label>
        <label><input type="radio" name="q5" value="She’s watching TV."> She’s watching TV.</label>
        <label><input type="radio" name="q5" value="She’s cooking."> She’s cooking.</label>
      </div>

      <div class="question">
        <p>6. What is Jack doing?</p>
        <label><input type="radio" name="q6" value="He’s watching videos."> He’s watching videos.</label>
        <label><input type="radio" name="q6" value="He’s working on his computer."> He’s working on his computer.</label>
        <label><input type="radio" name="q6" value="He’s studying Japanese."> He’s studying Japanese.</label>
      </div>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button onclick="location.reload();" class="button">Restart</button>

    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
     const questions = {
        q1: { answer: "He’s listening to music.", explanation: "➪ See the transcription below." },
        q2: { answer: "She’s learning a language.", explanation: "➪ See the transcription below." },
        q3: { answer: "She’s laughing.", explanation: "➪ See the transcription below." },
        q4: { answer: "He’s cooking.", explanation: "➪ See the transcription below." },
        q5: { answer: " She’s gardening.", explanation: "➪ See the transcription below." },
        q6: { answer: "He’s watching videos.", explanation: "➪ See the transcription below." },
     }
      let score = 0;
      let total = 6;
      let resultHTML = "<h2>Your Results:</h2><ul>";

      for (let i = 1; i <= total; i++) {
        const question = "q" + i;
        const selected = document.querySelector(`input[name="${question}"]:checked`);
        const userAnswer = selected ? selected.value : "no answer";

       if (userAnswer === questions[question].answer) {
          score++;
          resultHTML += `<li>Question ${i}: ✅ Correct</li>`;
        } else {
          resultHTML += `<li>Question ${i}: ❌ Incorrect (your answer: ${userAnswer})</li>`;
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

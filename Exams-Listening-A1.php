<!-- klaar met deze pagin  -->

<?php
session_start();
$title = "Exams-Listening-A1";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?> 

<body>
  <div class="container-training">  
    <h1>Exams-Listening-A1</h1>
    <p>Where are your friends from?</p>

    <!-- 🔊 AUDIO PLAYER -->
    <audio controls>
      <source src="audio/A1-audio-Where-are-your-friends-from.mp3" type="audio/mpeg">
      Your browser does not support the audio element.
    </audio>

    <form id="quizForm">
      <!-- EERSTE DEEL: MEERKEUZE VRAGEN -->
      <div class="question">
        <p>1. Where are her friends from?</p>
        <label><input type="radio" name="q1" value="America"> America</label>
        <label><input type="radio" name="q1" value="Argentina"> Argentina</label>
      </div>

      <div class="question">
        <p>2. What country does she talk about?</p>
        <label><input type="radio" name="q2" value="Spain"> Spain</label>
        <label><input type="radio" name="q2" value="Mexico"> Mexico</label>
      </div>

      <div class="question">
        <p>3. What country do some friends come from?</p>
        <label><input type="radio" name="q3" value="France"> France</label>
        <label><input type="radio" name="q3" value="Venezuela"> Venezuela</label>
      </div>

      <!-- TWEEDE DEEL: INVULVRAGEN MET DROPDOWNS -->
      <h2>What is the correct word? Listen to the audio to hear the answer!</h2>
      <p>Hello, my 
        <select name="q4">
          <option value="">--Select--</option>
          <option value="named">named</option>
          <option value="name">name</option>
        </select> 
        is Julie. I am from 
        <select name="q5">
          <option value="">--Select--</option>
          <option value="American">American</option>
          <option value="America">America</option>
        </select>. My question is, where are your 
        <select name="q6">
          <option value="">--Select--</option>
          <option value="friends">friends</option>
          <option value="friend">friend</option>
        </select> 
        from?
      </p>

      <p>My friends 
        <select name="q7">
          <option value="">--Select--</option>
          <option value="are">are</option>
          <option value="is">is</option>
        </select> 
        from America. My friends are from 
        <select name="q8">
          <option value="">--Select--</option>
          <option value="Argentina">Argentina</option>
          <option value="Argentine">Argentine</option>
        </select>. My friends are from 
        <select name="q9">
          <option value="">--Select--</option>
          <option value="Venezuelan">Venezuelan</option>
          <option value="Venezuela">Venezuela</option>
        </select>, and my friends are from 
        <select name="q10">
          <option value="">--Select--</option>
          <option value="spain">spain</option>
          <option value="spanish">spanish</option>
        </select>. I don't 
        <select name="q11">
          <option value="">--Select--</option>
          <option value="have">have</option>
          <option value="has">has</option>
        </select> 
        friends from 
        <select name="q12">
          <option value="">--Select--</option>
          <option value="France">France</option>
          <option value="Franch">Franch</option>
        </select>.
      </p>

      <p>And you, 
        <select name="q13">
          <option value="">--Select--</option>
          <option value="where">where</option>
          <option value="who">who</option>
        </select> 
        are your friends from?
      </p>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button type="button" onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: { answer: "Argentina" },
        q2: { answer: "Spain" },
        q3: { answer: "Venezuela" },
        q4: { answer: "name" },
        q5: { answer: "America" },
        q6: { answer: "friends" },
        q7: { answer: "are" },
        q8: { answer: "Arentina" },
        q9: { answer: "Venezuela" },
        q10: { answer: "Spain" },
        q11: { answer: "have" },
        q12: { answer: "France" },
        q13: { answer: "where" }
      };

      let score = 0;
      let total = Object.keys(questions).length;
      let resultHTML = "<h2>Your Results:</h2><ul>";

      for (let i = 1; i <= total; i++) {
        const questionKey = "q" + i;
        const selected = document.querySelector(`input[name="${questionKey}"]:checked`) 
                       || document.querySelector(`select[name="${questionKey}"]`);
        const userAnswer = selected ? selected.value : "No answer";
        const correct = questions[questionKey].answer;

        if (userAnswer === correct) {
          score++;
          resultHTML += `<li>Question ${i}: ✅ Correct</li>`;
        } else {
          resultHTML += `<li>Question ${i}: ❌ Incorrect (your answer: <strong>${userAnswer}</strong>, correct: <strong>${correct}</strong>)</li>`;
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
    name: "Exams-Listening-A1",
    subject: "English Exams",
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

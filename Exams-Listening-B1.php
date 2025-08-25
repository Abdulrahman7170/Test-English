<!-- klaar met deze pagin  -->

<?php
session_start();
$title = "Exams-Listening-B1";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?> 

<body>
  <div class="container-training">  
    <h1>Exams-Listening-B1</h1>
    <p>What do you usually eat for breakfast?</p>

    <!-- 🔊 AUDIO PLAYER -->
    <audio controls>
      <source src="audio/B1-audio-What-do-you-usually-eat-for-dinner.mp3" type="audio/mpeg">
      Your browser does not support the audio element.
    </audio>

    <!-- ⏰ TIMER -->
    <div id="timer" style="font-size: 1.5em; font-weight: bold; margin-bottom: 20px;">Time left: 10:00</div>

    <form id="quizForm">
      <!-- EERSTE DEEL: MEERKEUZE VRAGEN -->
      <div class="question">
        <p>1. What does she eat?</p>
        <label><input type="radio" name="q1" value="Vegetable soup"> Vegetable soup</label>
        <label><input type="radio" name="q1" value="Vegetable salad"> Fish soup</label>
      </div>

      <div class="question">
        <p>2. What does she especially like?</p>
        <label><input type="radio" name="q2" value="Soup and salad"> Soup and salad</label>
        <label><input type="radio" name="q2" value="Cheese and chicken"> Cheese and chicken</label>
      </div>

      <div class="question">
        <p>3. What is she trying to be?</p>
        <label><input type="radio" name="q3" value="Vegan"> Vegan</label>
        <label><input type="radio" name="q3" value="Vegetarian"> Vegetarian</label>
      </div>

      <!-- TWEEDE DEEL: INVULVRAGEN MET DROPDOWNS -->
      <h2>What is the correct word? Listen to the audio to hear the answer!</h2>

      <p>What do I usually eat for 
        <select name="q4">
          <option value="">--Select--</option>
          <option value="dinner">dinner</option>
          <option value="diner">diner</option>
        </select>?
      </p>

      <p>Okay, so every day is 
        <select name="q5">
          <option value="">--Select--</option>
          <option value="different">different</option>
          <option value="difference">difference</option>
        </select>. There isn't that one kind of food that I 
        <select name="q6">
          <option value="">--Select--</option>
          <option value="usually">usually</option>
          <option value="usual">usual</option>
        </select> 
        eat or that one dish that I always eat. No, 
        <select name="q7">
          <option value="">--Select--</option>
          <option value="every">every</option>
          <option value="never">never</option>
        </select> day is different. Sometimes I eat fish soup. Sometimes I eat 
        <select name="q8">
          <option value="">--Select--</option>
          <option value="vegetable">vegetable</option>
          <option value="vegetables">vegetables</option>
        </select> soup, sometimes noodles, 
        <select name="q9">
          <option value="">--Select--</option>
          <option value="sometimes">sometimes</option>
          <option value="some times">some times</option>
        </select> spaghetti. So every day is different. But if you ask me what do I love 
        <select name="q10">
          <option value="">--Select--</option>
          <option value="to">to</option>
          <option value="for">for</option>
        </select> eat or what do I prefer, I would 
        <select name="q11">
          <option value="">--Select--</option>
          <option value="say">say</option>
          <option value="said">said</option>
        </select> cheese and chicken. Oh my God! Anything 
        <select name="q12">
          <option value="">--Select--</option>
          <option value="that">that</option>
          <option value="what">what</option>
        </select> has cheese and chicken in it, I would die 
        <select name="q13">
          <option value="">--Select--</option>
          <option value="for">for</option>
          <option value="of">of</option>
        </select> it. Although I'm trying to be vegan. I want 
        <select name="q14">
          <option value="">--Select--</option>
          <option value="to">to</option>
          <option value="for">for</option>
        </select> be vegan, but I can't. I love chicken a 
        <select name="q15">
          <option value="">--Select--</option>
          <option value="lot">lot</option>
          <option value="let">let</option>
        </select>. Oh my God! Anything that has chicken and cheese 
        <select name="q16">
          <option value="">--Select--</option>
          <option value="in">in</option>
          <option value="of">of</option>
        </select> it, I would die 
        <select name="q17">
          <option value="">--Select--</option>
          <option value="for">for</option>
          <option value="from">from</option>
        </select> it.
      </p>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button type="button" onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: { answer: "Vegetable soup" },
        q2: { answer: "Cheese and chicken" },
        q3: { answer: "Vegan" },
        q4: { answer: "dinner" },
        q5: { answer: "different" },
        q6: { answer: "usually" },
        q7: { answer: "every" },
        q8: { answer: "vegetable" },
        q9: { answer: "sometimes" },
        q10: { answer: "to" },
        q11: { answer: "say" },
        q12: { answer: "that" },
        q13: { answer: "for" },
        q14: { answer: "to" },
        q15: { answer: "lot" },
        q16: { answer: "in" },
        q17: { answer: "for" },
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
    }

    // TIMER FUNCTIONALITEIT
    let timeLeft = 600; // 10 minutes in seconds
    const timerDisplay = document.getElementById("timer");

    function startTimer() {
      const countdown = setInterval(() => {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        timerDisplay.textContent = `Time left: ${minutes}:${seconds}`;

        if (timeLeft <= 0) {
          clearInterval(countdown);
          checkAnswers(); // Auto-submit
          alert("⏰ Time is up! Your answers have been submitted.");
        }

        timeLeft--;
      }, 1000);
    }

    // Start de timer zodra pagina laadt
    window.onload = startTimer;
    fetch("score_opslaan.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify({
    name: "Exams-Listening-B1",
    subject: "English Exams",
    score: score,
    date: new Date().toISOString().split('T')[0]
  })
})
.then(response => response.text())
.then(data => console.log("Score opgeslagen:", data))
.catch(error => console.error("Fout bij verzenden:", error));

  </script>
  <?php HTMLfooter(); ?>
</body>
</html>

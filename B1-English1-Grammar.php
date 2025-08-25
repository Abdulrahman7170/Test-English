<!-- klaar met deze pagin  -->
<?php
session_start();
$title = "B1 Grammar Test";

include "inc/function.php";
HTMLhead($title);
displaynav();
?>

<body>
  <div class="container-training">
    <h1>B1 Grammar practice 1</h1>
    <p>Choose the present simple or present continuous to complete the sentences below.</p>

    <form id="quizForm">
      <div class="question">
        <p>1. In Johannesburg most people ... at least five languages.</p>
        <label><input type="radio" name="q1" value="are speaking"> are speaking</label>
        <label><input type="radio" name="q1" value="speak"> speak</label>

        <p>2. Languages ... very fast. Half of world's languages will disappear by 2100.</p>
        <label><input type="radio" name="q2" value="disappear"> disappear</label>
        <label><input type="radio" name="q2" value="are disappearing"> are disappearing</label>

        <p>3. You can't see Tim now; he ... a bath.</p>
        <label><input type="radio" name="q3" value="'s having">'s having</label>
        <label><input type="radio" name="q3" value="has"> has</label>

        <p>4. Please keep quiet, I A: ... to the radio. You know I B: ... to the news in the mornings.</p>
        <p>A:</p>
        <label><input type="radio" name="q4" value="'m listening">'m listening</label>
        <label><input type="radio" name="q4" value="listen"> listen</label>

        <p>B:</p>
        <label><input type="radio" name="q5" value="'m listening">'m listening</label>
        <label><input type="radio" name="q5" value="listen"> listen</label>

        <p>5. What time ...?</p>
        <label><input type="radio" name="q6" value="is the first train leaving"> is the first train leaving</label>
        <label><input type="radio" name="q6" value="does the first train leave"> does the first train leave</label>

        <p>6. I ... a scarf, but today I ... one because it's unusually cold.</p>
        <label><input type="radio" name="q7" value="never wear"> never wear</label>
        <label><input type="radio" name="q7" value="'m never wearing">'m never wearing</label>

        <p>7. I finished watching the series you recommended. Now I ... another one.</p>
        <label><input type="radio" name="q8" value="watch"> watch</label>
        <label><input type="radio" name="q8" value="'m watching">'m watching</label>

        <p>8. What ... tonight? Would you like to come and watch the game?</p>
        <label><input type="radio" name="q9" value="are you doing"> are you doing</label>
        <label><input type="radio" name="q9" value="do you do"> do you do</label>

        <p>9. Nobody ... they will win the match.</p>
        <label><input type="radio" name="q10" value="is thinking"> is thinking</label>
        <label><input type="radio" name="q10" value="thinks"> thinks</label>

        <p>10. You look worried. What ...?</p>
        <label><input type="radio" name="q11" value="do you think"> do you think</label>
        <label><input type="radio" name="q11" value="are you thinking"> are you thinking</label>
      </div>

      <button type="button" onclick="checkAnswers()" class="button" >Check Answers</button>
    </form> 

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: {
          answer: "speak",
          explanation: "➪ We use the present simple for permanent situations or things that are usually or often true."
        },
        q2: {
          answer: "are disappearing",
          explanation: "➪ We use the present continuous to talk about situations that are changing or developing."
        },
        q3: {
          answer: "'s having",
          explanation: "➪ We use the present continuous for actions in progress now or 'around now'. The verb 'have' is dynamic here."
        },
        q4: {
          answer: "'m listening",
          explanation: "➪ Present continuous for actions in progress now."
        },
        q5: {
          answer: "listen",
          explanation: "➪ Present simple for habits or routines."
        },
        q6: {
          answer: "does the first train leave",
          explanation: "➪ Present simple to refer to timetabled future events."
        },
        q7: {
          answer: "never wear",
          explanation: "➪ Present simple for habits."
        },
        q8: {
          answer: "'m watching",
          explanation: "➪ Present continuous for temporary actions or events around now."
        },
        q9: {
          answer: "are you doing",
          explanation: "➪ Present continuous for future arrangements."
        },
        q10: {
          answer: "thinks",
          explanation: "➪ Present simple with stative verbs like 'think' meaning 'believe'."
        },
        q11: {
          answer: "are you thinking",
          explanation: "➪ Present continuous for the mental process of thinking."
        }
      };

      let score = 0;
      let total = 10;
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
    name: "B1 Grammar Test",
    subject: "English Grammar",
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

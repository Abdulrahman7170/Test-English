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
    <p>Listen to six people talk about their personal experiences with money, and for questions 1 to 6, choose the correct answer.</p>

    <video width="100%" controls>
      <source src="video/B1-Listening-Test-3.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1.Joseph...</p>
        <label><input type="radio" name="q1" value="has bought a new bike."> has bought a new bike.</label>
        <label><input type="radio" name="q1" value="needs to take a loan."> needs to take a loan.</label>
        <label><input type="radio" name="q1" value="will have a new bike soon."> will have a new bike soon.</label>
      </div>

      <div class="question">
        <p>2.Taylor...</p>
        <label><input type="radio" name="q2" value="uses cash for her shopping.">uses cash for her shopping.</label>
        <label><input type="radio" name="q2" value="doesn't use cheques anymore.">doesn't use cheques anymore.</label>
        <label><input type="radio" name="q2" value="is a street performer.">is a street performer.</label>
      </div>

      <div class="question">
        <p>3.Dina...</p>
        <label><input type="radio" name="q3" value="helped a friend to pay her rent."> helped a friend to pay her rent.</label>
        <label><input type="radio" name="q3" value="works in a bank."> works in a bank.</label>
        <label><input type="radio" name="q3" value="lent her friend money for medical expenses.">lent her friend money for medical expenses.</label>
      </div>

      <div class="question">
        <p>4.Liam...</p>
        <label><input type="radio" name="q4" value="has much less money for leisure now."> has much less money for leisure now.</label>
        <label><input type="radio" name="q4" value="never feels like going out with friends."> never feels like going out with friends.</label>
        <label><input type="radio" name="q4" value="wants to go on holiday."> wants to go on holiday.</label>
      </div>

      <div class="question">
        <p>5.Ben...</p>
        <label><input type="radio" name="q5" value="will save money every month."> will save money every month.</label>
        <label><input type="radio" name="q5" value="works as a mechanic."> works as a mechanic.</label>
        <label><input type="radio" name="q5" value="owes money to the mechanic."> owes money to the mechanic.</label>
      </div>

      <div class="question">
        <p>6.Sophie...</p>
        <label><input type="radio" name="q6" value="regrets lending money to family.">regrets lending money to family.</label>
        <label><input type="radio" name="q6" value="borrowed money from a cousin.">borrowed money from a cousin.</label>
        <label><input type="radio" name="q6" value="is in a difficult financial situation.">is in a difficult financial situation.</label>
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
        answer: "will have a new bike soon.",
        explanation: "‣ Joseph is still saving and hopes to buy a bike soon without taking a loan."
      },
      q2: {
        answer: "doesn't use cheques anymore.",
        explanation: "‣ Taylor now uses cards exclusively for all purchases, including small ones."
      },
      q3: {
        answer: "helped a friend to pay her rent.",
        explanation: "‣ Dina lent her friend money to help cover her rent instead of letting her take out a high-interest loan."
      },
      q4: {
        answer: "has much less money for leisure now.",
        explanation: "‣ Liam's increased mortgage means he has less money for leisure activities like going out with friends or going on holidays."
      },
      q5: {
        answer: "will save money every month.",
        explanation: "‣ Ben learned the importance of saving for emergencies after his car repair and plans to save some money each month from now on."
      },
      q6: {
        answer: " regrets lending money to family.",
        explanation: "‣ Sophie experienced problems after lending money to her cousin and now believes it's better to avoid mixing money with family."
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

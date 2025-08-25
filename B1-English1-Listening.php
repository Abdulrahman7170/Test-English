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
    <p>Listen to four people share their personal school experiences, and for questions 1 to 7, choose the correct answer.</p>

    <video class="video" controls>
      <source src="video/B1-Listening-Test-1.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>

    <form id="quizForm">
      <div class="question">
        <p>1. Why does Sam mention the essays?</p>
        <label><input type="radio" name="q1" value="To describe how hard he has to work."> To describe how hard he has to work.</label>
        <label><input type="radio" name="q1" value="Because he is proud of his last essay."> Because he is proud of his last essay.</label>
        <label><input type="radio" name="q1" value="To state that he needs to stop."> To state that he needs to stop.</label>
      </div>

      <div class="question">
        <p>2.Why are Sam's exams so crucial?</p>
        <label><input type="radio" name="q2" value="Because it's his last semester."> Because it's his last semester.</label>
        <label><input type="radio" name="q2" value="Because he wants to study in a foreign country."> Because he wants to study in a foreign country.</label>
        <label><input type="radio" name="q2" value="Because he needs a good mark in German."> Because he needs a good mark in German.</label>
      </div>

      <div class="question">
        <p>3.Why did Jessica have to drop a class last term?</p>
        <label><input type="radio" name="q3" value="Because she wanted more flexibility in her schedule."> Because she wanted more flexibility in her schedule.</label>
        <label><input type="radio" name="q3" value="Because balancing both work and school was too much."> Because balancing both work and school was too much.</label>
        <label><input type="radio" name="q3" value="Because the assignments were too hard."> Because the assignments were too hard.</label>
      </div>

      <div class="question">
        <p>4. What does Jessica say she's learning from studying online?</p>
        <label><input type="radio" name="q4" value="How to use digital tools.">How to use digital tools.</label>
        <label><input type="radio" name="q4" value="How to be more productive."> How to be more productive.</label>
        <label><input type="radio" name="q4" value="How to work with people."> How to work with people.</label>
      </div>

      <div class="question">
        <p>5. Why did Liam have to retake some exams?</p>
        <label><input type="radio" name="q5" value="Because he didn't take them when he was at school."> Because he didn't take them when he was at school.</label>
        <label><input type="radio" name="q5" value="Because they weren't easy."> Because they weren't easy.</label>
        <label><input type="radio" name="q5" value="Because his marks weren't good enough."> Because his marks weren't good enough.</label>
      </div>

      <div class="question">
        <p>6. What would Liam like to do after his graduation?</p>
        <label><input type="radio" name="q6" value="Pursue advanced studies in engineering."> Pursue advanced studies in engineering.</label>
        <label><input type="radio" name="q6" value="Start a business."> Start a business.</label>
        <label><input type="radio" name="q6" value="Work in a different field.">Work in a different field.</label>
      </div>

      <div class="question">
        <p>7.Why didn't Daniel get good grades in high school?</p>
        <label><input type="radio" name="q7" value="He had trouble adapting to all the changes."> He had trouble adapting to all the changes.</label>
        <label><input type="radio" name="q7" value="He was hanging out with the wrong people."> He was hanging out with the wrong people.</label>
        <label><input type="radio" name="q7" value="He didn't understand the importance of studying."> He didn't understand the importance of studying.</label>
      </div>

      <button type="button" class="button" onclick="checkAnswers()">Check answers</button>
      <button onclick="location.reload();" class="button">Restart</button>
    </form>

    <div id="result"></div>
  </div>

  <script>
    function checkAnswers() {
      const questions = {
        q1: { answer: "To describe how hard he has to work.", explanation: "➪ Sam talks about how challenging the essays are and how many they have to do, showing the effort he has to put into his studies." },
        q2: { answer: "Because he wants to study in a foreign country.", explanation: "➪ Sam mentions his plans to study abroad, and passing his exams is essential for making that possible." },
        q3: { answer: "Because balancing both work and school was too much.", explanation: "➪ Jessica explains that it was difficult to manage both her job and her coursework at the same time." },
        q4: { answer: "How to work with people.", explanation: "➪ Jessica mentions learning teamwork skills from her group tasks and collaboration in online classes." },
        q5: { answer: "Because his marks weren't good enough.", explanation: "➪ Liam had to retake exams because he failed them on his first try, indicating his marks were too low." },
        q6: { answer: " Pursue advanced studies in engineering.", explanation: "➪ Liam mentions wanting to specialize further, which would involve more studies in engineering." },
        q7: { answer: "He was hanging out with the wrong people.", explanation: "➪ Daniel says his grades were bad because of the influence of new friends." },
      };

      let score = 0;
      let total = 7;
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
</body>
</html>

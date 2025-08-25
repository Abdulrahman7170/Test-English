<?php
session_start();
$title = "A1 Grammar Test";

include "inc/function.php"; 
HTMLhead($title);           
displaynav();
?>

<body>
    <div class="container-training">
        <h1>A1 Grammar practice 1</h1>
        <p>grammar exam</p>

        <form id="quizForm">
            <div class="question">
                <p>1. She ... four languages.</p>
                <label><input type="radio" name="q1" value="speak">speak</label>
                <label><input type="radio" name="q1" value="speaks">speaks</label>

                <p>2. Jane is a teacher. She ... French.</p>
                <label><input type="radio" name="q2" value="teach">teach</label>
                <label><input type="radio" name="q2" value="teaches">teaches</label>

                <p>3. When the kettle ..., will you make some tea?</p>
                <label><input type="radio" name="q3" value="boil">boil</label>
                <label><input type="radio" name="q3" value="boils">boils</label>

                <p>4. I always ... the window at night because it is cold.</p>
                <label><input type="radio" name="q4" value="close">close</label>
                <label><input type="radio" name="q4" value="closes">closes</label>

                <p>5. Those shoes ... too much.</p>
                <label><input type="radio" name="q5" value="cost">cost</label>
                <label><input type="radio" name="q5" value="costs">costs</label>

                <p>6. The food in Japan is expensive. It ___ a lot to live there.</p>
                <label><input type="radio" name="q6" value="cost">cost</label>
                <label><input type="radio" name="q6" value="costs">costs</label>

                <p>7. His job is great because he ... a lot of people</p>
                <label><input type="radio" name="q7" value="meet">meet</label>
                <label><input type="radio" name="q7" value="meets">meets</label>

                <p>8. He always ... his car on Sundays.</p>
                <label><input type="radio" name="q8" value="wash">wash</label>
                <label><input type="radio" name="q8" value="washes">washes</label>

                <p>9. My watch is broken and it ... to be fixed again</p>
                <label><input type="radio" name="q9" value="need">need</label>
                <label><input type="radio" name="q9" value="needs">needs</label>

                <p>10. I ... to watch movies</p>
                <label><input type="radio" name="q10" value="love">love</label>
                <label><input type="radio" name="q10" value="loves">loves</label>
            </div>

            <button type="button" onclick="checkAnswers()">Check Answers</button>
        </form>

        <div id="result" style="margin-top: 20px; font-weight: bold;"></div>
    </div>

    <script>
        function checkAnswers() {
            const correctAnswers = {
                q1: "speaks",
                q2: "teaches",
                q3: "boils",
                q4: "close",
                q5: "cost",
                q6: "costs",
                q7: "meets",
                q8: "washes",
                q9: "needs",
                q10: "love"
            };

            let score = 0;
            let total = Object.keys(correctAnswers).length;

            for (let key in correctAnswers) {
                const radios = document.getElementsByName(key);
                for (let radio of radios) {
                    if (radio.checked) {
                        if (radio.value === correctAnswers[key]) {
                            score++;
                        }
                        break;
                    }
                }
            }

            document.getElementById("result").textContent = `You got ${score} out of ${total} correct.`;

            // Optioneel: resultaat naar backend sturen
            fetch("score_opslaan.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    name: "A1 Grammar Test",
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

<!DOCTYPE html>
<html>
<head>
    <title>Character Counter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #121212;
            color: #ffffff;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-width: 300px;
            height: auto;
        }
        h1 {
            text-align: center;
            margin-top: 10px;
            font-size: 24px;
            color: #00bfff; 
        }
        p {
            text-align: center;
        }
        form {
            margin: 20px auto;
            text-align: center;
        }
        input[type="text"] {
            width: 300px;
            padding: 5px;
        }
        button {
            padding: 5px 10px;
            margin-top: 10px;
        }
        .output {
            background-color: #1e1e1e;
            padding: 15px;
            border: 1px solid #333;
            margin-top: 20px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        .output h2 {
            color: #00bfff;
        }
    </style>
</head>
<body>
    <div class="logo">
        <img src="Logo.png" alt="Vaughn's Character Counter Logo">
        <h1>Vaughn's Character Counter</h1>
    </div>

    <p>Enter a sentence below and click "Analyze" to see the results.</p>
    
    <form method="post" action="">
        <label for="sentence">Sentence:</label><br>
        <input type="text" id="sentence" name="sentence" required><br><br>
        <button type="submit">Analyze</button>
    </form>
    
    <?php
    $originalSentence = "";
    $totalCharacters = 0;
    $totalWords = 0;
    $totalVowels = 0;
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sentence'])) {
        $originalSentence = htmlspecialchars($_POST['sentence']);
        
        $totalCharacters = strlen($originalSentence);
        $totalWords = str_word_count($originalSentence);
        
        $vowels = ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'];
        $totalVowels = 0;
        for ($i = 0; $i < strlen($originalSentence); $i++) {
            if (in_array($originalSentence[$i], $vowels)) {
                $totalVowels++;
            }
        }
        
        echo '<div class="output">';
        echo '<h2>Results</h2>';
        echo '<p><strong>Original Sentence:</strong> ' . $originalSentence . '</p>';
        echo '<ul>';
        echo '<li><strong>Total Number of Characters:</strong> ' . $totalCharacters . ' (using strlen())</li>';
        echo '<li><strong>Total Number of Words:</strong> ' . $totalWords . ' (using str_word_count())</li>';
        echo '<li><strong>Number of Vowels:</strong> ' . $totalVowels . ' (counting a, e, i, o, u in both cases via loop)</li>';
        echo '</ul>';
        echo '</div>';
    }
    ?>
</body>
</html>
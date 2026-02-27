<!-- 1.	Find highest and lowest Marks in array using sort,rsort -->
<?php
$marks = [78, 95, 60, 88, 45];

sort($marks); 
echo "Lowest Mark: " . $marks[0];

rsort($marks);
echo "<br>Highest Mark: " . $marks[0];
?>

<!-- 2.	Merge and sort array -->

<?php
$arr1 = [5, 2, 8];
$arr2 = [1, 9, 3];

$merged = array_merge($arr1, $arr2);

sort($merged);

echo "Merged & Sorted Array:<br>";
print_r($merged);
?>

<!-- 3.	Student marks system - associative array, find total and avg of marks -->

<?php
$student = [
    "Tamil" => 80,
    "English" => 75,
    "Maths" => 90,
    "Science" => 85
];

$total = array_sum($student);
$average = $total / count($student);

echo "Total Marks: " . $total;
echo "<br>Average Marks: " . $average;
?>

<!-- 4.	Palindrome  same forward and backward -->

<?php
$word = "madam";

$reverse = strrev($word);

if($word == $reverse){
    echo "It is a Palindrome";
} else {
    echo "Not a Palindrome";
}
?>

<!-- 4.	Palindrome  same forward and backward -->

<?php
$text = "Hello World PHP";

$words = str_word_count($text);
$characters = strlen($text);
$spaces = substr_count($text, " ");

echo "Word Count: " . $words;
echo "<br>Character Count: " . $characters;
echo "<br>Space Count: " . $spaces;
?>

<!-- 6.	Remove all spaces -->

<?php
$text = "Hello World PHP";

$noSpace = str_replace(" ", "", $text);

echo "Without Spaces: " . $noSpace;
?>

<!-- 7.	Find longest word in a sentence -->

<?php
$sentence = "PHP is a powerful programming language";

$words = explode(" ", $sentence);

$longest = "";

foreach($words as $word){
    if(strlen($word) > strlen($longest)){
        $longest = $word;
    }
}

echo "Longest Word: " . $longest;
?>
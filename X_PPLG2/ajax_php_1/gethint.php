<?PHP
// Array with names
$a[] = "aerist";    
$a[] = "april"; 
$a[] = "caroline";  
$a[] = "dave";  
$a[] = "devin";  
$a[] = "dharma";
$a[] = "felix";
$a[] = "fenny";
$a[] = "forbe";
$a[] = "gbariel";
$a[] = "gerald";
$a[] = "jo calvin";
$a[] = "jordan";
$a[] = "joshua";
$a[] = "juan";
$a[] = "keyleen";
$a[] = "lovieko";
$a[] = "marvel";
$a[] = "moshe";
$a[] = "nathan";
$a[] = "nicolas";
$a[] = "nur";
$a[] = "puspita";
$a[] = "quincy";
$a[] = "regina";
$a[] = "reynard";
$a[] = "ryo";
$a[] = "sam";
$a[] = "valen";
$a[] = "kendru";                                                  
// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;
?>
<?php
// ===================================================
// TUTORIAL #13: Variable Scope
// - Local scope: Variables declared in functions exist only inside them.
// - Global scope: Variables declared outside cannot be accessed inside functions directly.
// - Use 'global' keyword or pass by reference (&) to alter global variables.
// ===================================================

$name = 'mario'; // Global variable

function sayHello()
{
    global $name; // References global variable
    $name = 'yoshi'; // Changes global variable
    echo "hello $name ";
}

sayHello();
echo $name; // Outputs 'yoshi'

function sayBye(&$name)
{ // Passed by reference
    $name = 'wario';
}

sayBye($name);
echo $name; // Outputs 'wario'

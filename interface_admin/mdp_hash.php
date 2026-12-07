<?php
//Hashage du mdp
$MDP='Cacahuete';

$pwd_hashed = password_hash($MDP,PASSWORD_DEFAULT);

echo password_verify($MDP,$pwd_hashed);


?> 
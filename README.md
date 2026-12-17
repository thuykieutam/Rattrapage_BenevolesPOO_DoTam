# Rattrapage_BenevolesPOO_DoTam
Rendu du rattrapage PHP Bénévoles POO

Partie question:

1) Dans votre projet, quelles classes héritent d’autres classes, et qu’est-ce que cet héritage vous a évité d’écrire ?
- Dans mon projet, la classe ControllerHome hérite de la classe mère Controller, ModelBenevole hérite de Model et ViewHome hérite de View. Cet héritage me permet d'éviter de réécire les codes qui sont communs (ex: View contient les fonctions d'affichage de header, main et footer, en héritant de View, dans page ViewHome.php, je n'ai pas à réécrire les fonctions herder et footer, mais juste la partie main qui est différente ).

2) Lorsque render() appelle displayAll(), c’est le displayMain() de ViewHome qui s’exécute, et non celui de View. Pourquoi ? Comment s’appelle ce mécanisme ?

3) Pourquoi hache-t-on un mot de passe plutôt que de le stocker en clair dans la base de données ?
- On hache le mot de passe pour anticiper les situations où les personnes tiers arrivent à voir la base de donnée, cela les empêcherai de voir le mot de passe tel que l'utilisateur a renseigné. Cela permet de protéger les données utilisateurs.
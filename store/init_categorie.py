from gui.models import Categorie

categorie_a_ajouter=[
    Categorie(nom_c='PC'),
    Categorie(nom_c='Composant'),
    Categorie(nom_c='Périphérique'),
    Categorie(nom_c='Stockage'),
    Categorie(nom_c='Réseaux'),
    Categorie(nom_c='Serveurs'),
]
Categorie.objects.bulk_create(categorie_a_ajouter)
from gui.models import EtatDeCommande

etat_a_ajouter=[
    EtatDeCommande(etat="A traiter"),
    EtatDeCommande(etat="En cours"),
    EtatDeCommande(etat="Terminée"),
]
EtatDeCommande.objects.bulk_create(etat_a_ajouter)
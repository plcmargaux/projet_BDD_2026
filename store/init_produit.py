id_grafrom gui.models import Produit

produit_a_ajouter=[
    Produit(code_produit=567886,nom_p="PC Mac",prix=987.77,quantite_en_stock=95,id_categorie_id=1),
    Produit(code_produit=78057, nom_p="PC Windows", prix=825.45, quantite_en_stock=86, id_categorie_id=1),
    Produit(code_produit=567252, nom_p="PC Linux", prix=896.86, quantite_en_stock=24, id_categorie_id=1),
    Produit(code_produit=44927, nom_p="Carte graphique", prix=466.41, quantite_en_stock=92, id_categorie_id=2),
    Produit(code_produit=678291, nom_p="RAM", prix=554.42, quantite_en_stock=76, id_categorie_id=2),
    Produit(code_produit=360023, nom_p="Processeur", prix=196.29, quantite_en_stock=63, id_categorie_id=2),
    Produit(code_produit=277938, nom_p="Souris", prix=71.27, quantite_en_stock=13, id_categorie_id=3),
    Produit(code_produit=150860, nom_p="Casque audio", prix=70.58, quantite_en_stock=14, id_categorie_id=3),
    Produit(code_produit=568331, nom_p="Enceinte", prix=251.58, quantite_en_stock=82, id_categorie_id=3),
    Produit(code_produit=416437, nom_p="USB 64 Go", prix=19.13, quantite_en_stock=94, id_categorie_id=4),
    Produit(code_produit=764225, nom_p="USB 128 Go", prix=38.26, quantite_en_stock=24, id_categorie_id=4),
    Produit(code_produit=823051, nom_p="Disque externe", prix=153.88, quantite_en_stock=62, id_categorie_id=4),
    Produit(code_produit=642437, nom_p="Routeur wifi", prix=67.47, quantite_en_stock=82, id_categorie_id=5),
    Produit(code_produit=506920, nom_p="Amplificateur wifi", prix=55.74, quantite_en_stock=15, id_categorie_id=5),
    Produit(code_produit=580526, nom_p="Serveur", prix=1710.19, quantite_en_stock=22, id_categorie_id=6),
]
Produit.objects.bulk_create(produit_a_ajouter)
from django.db import models


class Ville(models.Model):
    code_postal = models.IntegerField(primary_key=True, db_column='Code_postal')
    nom_v = models.CharField(max_length=50, db_column='Nom_v')

    def __str__(self):
        return f'{self.code_postal} {self.nom_v}'
    class Meta:
        db_table = 'ville'

class Client(models.Model):
    e_mail = models.EmailField(max_length=50, primary_key=True, db_column='E_mail')
    nom = models.CharField(max_length=50, db_column='Nom')
    prenom = models.CharField(max_length=50, db_column='Prenom')
    rue = models.CharField(max_length=50, db_column='Rue')
    n_adre = models.CharField(max_length=5, db_column='N_adre')
    mdp_client = models.CharField(max_length=50, db_column='MDP_client')
    liste_noire = models.BooleanField(default=False, db_column='Liste_noire')
    code_postal = models.ForeignKey(
        Ville, 
        on_delete=models.PROTECT, 
        db_column='Code_postal',
        related_name='clients'
    )

    class Meta:
        db_table = 'client'

class Grade(models.Model):
    id_grade = models.AutoField(primary_key=True, db_column='IDgrade')
    nom_du_grade = models.CharField(max_length=50, db_column='Nom_du_grade')

    def __str__(self):
        return self.nom_du_grade

    class Meta:
        db_table = 'grade'

class Employe(models.Model):
    id_employe = models.AutoField(primary_key=True, db_column='IDemploye')
    nom_e = models.CharField(max_length=50, db_column='Nom_e')
    prenom_e = models.CharField(max_length=50, db_column='Prenom_e')
    mdp_employe = models.CharField(max_length=50, db_column='MDP_employe')
    id_grade = models.ForeignKey(
        Grade, 
        on_delete=models.PROTECT, 
        db_column='IDgrade',
        related_name='employes'
    )

    class Meta:
        db_table = 'employe'

class Categorie(models.Model):
    id_categorie = models.AutoField(primary_key=True, db_column='IDcategorie')
    nom_c = models.CharField(max_length=50, db_column='Nom_c')

    class Meta:
        db_table = 'categorie'

class Produit(models.Model):
    code_produit = models.IntegerField(primary_key=True, db_column='Code_produit')
    nom_p = models.CharField(max_length=50, db_column='Nom_p')
    prix = models.DecimalField(max_digits=15, decimal_places=2, db_column='Prix')
    quantite_en_stock = models.IntegerField(db_column='Quantite_en_stock')
    id_categorie = models.ForeignKey(
        Categorie, 
        on_delete=models.PROTECT, 
        db_column='IDcategorie',
        related_name='produits'
    )
    def __str__(self):
        return f'{self.code_produit} [{self.id_categorie.nom_c}] {self.nom_p} {self.prix}€'

    class Meta:
        db_table = 'produit'

class EtatDeCommande(models.Model):
    id_etat_commande = models.AutoField(primary_key=True, db_column='IDetat_commande')
    etat = models.CharField(max_length=50, db_column='Etat')

    class Meta:
        db_table = 'etat_de_commande'

class Commande(models.Model):
    n_commande = models.AutoField(primary_key=True, db_column='N_commande')
    date = models.DateField(db_column='Date')
    commentaires = models.CharField(max_length=255, db_column='Commentaires')
    e_mail = models.ForeignKey(
        Client, 
        on_delete=models.PROTECT, 
        db_column='E_mail',
        related_name='commandes'
    )
    # Relations Many-to-Many via les tables intermédiaires
    employes = models.ManyToManyField(Employe, through='EnCharge', related_name='commandes')
    etats = models.ManyToManyField(EtatDeCommande, through='LienEtat', related_name='commandes')
    articles = models.ManyToManyField(Produit, through='ListeDArticles', related_name='commandes')

    class Meta:
        db_table = 'commande'

# --- Tables de liaison (Relations N-N) ---

class EnCharge(models.Model):
    n_commande = models.ForeignKey(Commande, on_delete=models.PROTECT, db_column='N_commande')
    id_employe = models.ForeignKey(Employe, on_delete=models.PROTECT, db_column='IDemploye')

    class Meta:
        db_table = 'en_charge'
        constraints = [
            models.UniqueConstraint(fields=['n_commande', 'id_employe'], name='pk_en_charge')
        ]


class LienEtat(models.Model):
    n_commande = models.ForeignKey(Commande, on_delete=models.PROTECT, db_column='N_commande')
    id_etat_commande = models.ForeignKey(EtatDeCommande, on_delete=models.PROTECT, db_column='IDetat_commande')
    date_heure = models.DateTimeField(db_column='Date_heure')

    class Meta:
        db_table = 'lien_etat'
        constraints = [
            models.UniqueConstraint(fields=['n_commande', 'id_etat_commande'], name='pk_lien_etat')
        ]


class ListeDArticles(models.Model):
    n_commande = models.ForeignKey(Commande, on_delete=models.PROTECT, db_column='N_commande')
    code_produit = models.ForeignKey(Produit, on_delete=models.PROTECT, db_column='Code_produit')
    quantite = models.IntegerField(db_column='Quantite')

    class Meta:
        db_table = "liste_d'articles"
        managed=False
        constraints = [
            models.UniqueConstraint(fields=['n_commande', 'code_produit'], name='pk_liste_articles')
        ]

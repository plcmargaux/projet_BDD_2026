from itertools import groupby
from django . views . generic import CreateView , DeleteView , UpdateView , ListView
from django import forms
from gui.models import Client, Ville, Grade, Employe, Categorie, Produit, EtatDeCommande, Commande, EnCharge, LienEtat, ListeDArticles

class InscriptionClientForm(forms.ModelForm):
    class Meta:
        model = Client
        fields = ['e_mail', 'nom', 'prenom', 'rue', 'n_adre', 'mdp_client', 'code_postal']
        widgets = {
            'mdp_client': forms.PasswordInput(),
        }

class ConnexionClientForm(forms.Form):
    e_mail = forms.EmailField(label="E-mail")
    mdp_client = forms.CharField(label="Mot de passe", widget=forms.PasswordInput())
    
class ModificationClientForm(forms.ModelForm):
    class Meta:
        model=Client
        fields = ['nom', 'prenom', 'rue', 'n_adre', 'mdp_client', 'code_postal']
        widgets = {
            'mdp_client': forms.PasswordInput(),
        }

class AffichageClientForm(forms.ModelForm):
    class Meta:
        model = Client
        fields = ['e_mail', 'nom', 'prenom', 'rue', 'n_adre', 'code_postal']

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        for field in self.fields.values():
            field.disabled = True

class CommandeClientForm(forms.Form):
    produit = forms.ModelChoiceField(
        queryset=Produit.objects.filter(quantite_en_stock__gt=0),
        label="Produit"
    )
    quantite = forms.IntegerField(min_value=1, initial=1, label="Quantité")
    commentaires = forms.CharField(
        max_length=255,
        required=False,
        widget=forms.Textarea(attrs={'rows': 2}),
        label="Commentaires"
    )

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)

        # 1. Récupération des produits en stock triés par catégorie
        produits = self.fields['produit'].queryset.select_related('id_categorie').order_by('id_categorie', 'pk')

        # 2. Construction des groupes pour le menu déroulant
        choix_groupes = [('', self.fields['produit'].empty_label)]

        for categorie, groupe_produits in groupby(produits, key=lambda p: str(p.id_categorie.nom_c)):
            options = [(p.pk, str(p)) for p in groupe_produits]
            choix_groupes.append((categorie, options))

        # 3. Application des choix groupés au champ
        self.fields['produit'].choices = choix_groupes


class CommandList(ListView):
    model = Commande
    template_name = 'gui/liste_commande.html'
    context_object_name = 'commandes'

    def get_context_data(self, **kwargs):
        context = super().get_context_data(**kwargs)
        client_email = self.request.session.get('client_email')
        commandes_brutes = Commande.objects.filter(e_mail=client_email).order_by('-n_commande')

        liste_commandes = []
        for cmd in commandes_brutes:
            lignes_articles = ListeDArticles.objects.filter(n_commande=cmd).select_related('code_produit')

            prix_total = sum(ligne.code_produit.prix * ligne.quantite for ligne in lignes_articles)
            articles_str = ", ".join(f"{ligne.code_produit.nom_p} (x{ligne.quantite})" for ligne in lignes_articles)

            dernier_lien_etat = LienEtat.objects.filter(n_commande=cmd).order_by('-date_heure').first()
            etat_actuel = dernier_lien_etat.id_etat_commande.etat if dernier_lien_etat else "Inconnu"

            liste_commandes.append({
                'n_commande': cmd.n_commande,
                'date': cmd.date,
                'articles': articles_str,
                'etat': etat_actuel,
                'commentaires': cmd.commentaires,
                'prix_total': prix_total,
            })

        context['commandes'] = liste_commandes
        return context


class ConnexionAdminForm(forms.Form):
    ID = forms.IntegerField(label="ID")
    mdp_admin = forms.CharField(label="Mot de passe", widget=forms.PasswordInput())

class AjoutEmployeForm(forms.ModelForm):
    class Meta:
        model=Employe
        fields=["nom_e","prenom_e","mdp_employe","id_grade"]
        widgets = {
            'mdp_employe': forms.PasswordInput(),
        }

class EmployeList(ListView):
    model = Employe
    template_name = 'gui/liste_employe.html'

class ModifEmployeForm(forms.Form):
    ID = forms.IntegerField(label="ID")

class AdminModificationEmployeForm(forms.ModelForm):
    class Meta:
        model = Employe
        fields = ['nom_e', 'prenom_e', 'id_grade']

class ListeNoireForm(forms.Form):
    Email=forms.CharField(label="Email du Client")

class CommandeList(ListView):
    model = Commande
    template_name = 'gui/liste_commande2.html'
    context_object_name = 'commandes'
    def get_context_data(self, **kwargs):
        context = super().get_context_data(**kwargs)
        commandes_brutes = Commande.objects.all().order_by('n_commande')

        liste_commandes = []
        for cmd in commandes_brutes:
            dernier_lien_etat = LienEtat.objects.filter(n_commande=cmd).order_by('-date_heure').first()
            etat_actuel = dernier_lien_etat.id_etat_commande.etat if dernier_lien_etat else "Inconnu"
            if etat_actuel == "Terminée":
                continue
            lignes_articles = ListeDArticles.objects.filter(n_commande=cmd).select_related('code_produit')

            articles_str = ", ".join(f"{ligne.code_produit.nom_p} (x{ligne.quantite})" for ligne in lignes_articles)

            liste_commandes.append({
                'n_commande': cmd.n_commande,
                'date': cmd.date,
                'articles': articles_str,
                'etat': etat_actuel,
                'commentaires': cmd.commentaires,
            })

        context['commandes'] = liste_commandes
        return context

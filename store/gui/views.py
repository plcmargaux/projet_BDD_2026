from datetime import date, datetime
from django.db import transaction
from django.http import HttpResponse
from django.shortcuts import render,redirect, get_object_or_404
from django.contrib import messages
from django . db . models import ProtectedError
from gui . models import Client, Ville, Grade, Employe, Categorie, Produit, EtatDeCommande, Commande, EnCharge, LienEtat, ListeDArticles
from gui.forms import InscriptionClientForm, ConnexionClientForm, ModificationClientForm, AffichageClientForm, CommandeClientForm, CommandList, ConnexionAdminForm, AjoutEmployeForm, ModifEmployeForm, AdminModificationEmployeForm, ListeNoireForm

def accueil(request):
    if request.method == 'POST':
        if 'btn_client' in request.POST:
            return redirect('con_cl/')
        elif 'btn_employe' in request.POST:
            return redirect('con_em/')
        elif 'btn_admin' in request.POST:
            return redirect('con_ad/')
    return render(request,'gui/accueil.html')

def auth_client(request):
    inscription_form = InscriptionClientForm()
    connexion_form = ConnexionClientForm()

    if request.method == 'POST':
        # Cas 1 : Le bouton "S'inscrire" a été cliqué
        if 'btn_inscription' in request.POST:
            inscription_form = InscriptionClientForm(request.POST)
            if inscription_form.is_valid():
                inscription_form.save()
                messages.success(request, "Inscription réussie ! Vous pouvez vous connecter.")
                return redirect('page_cl/')

        # Cas 2 : Le bouton "Se connecter" a été cliqué
        elif 'btn_connexion' in request.POST:
            connexion_form = ConnexionClientForm(request.POST)
            if connexion_form.is_valid():
                email = connexion_form.cleaned_data['e_mail']
                mdp = connexion_form.cleaned_data['mdp_client']
                try:
                    client = Client.objects.get(e_mail=email, mdp_client=mdp)
                    request.session['client_email'] = client.e_mail
                    return redirect('page_cl/')
                except Client.DoesNotExist:
                    messages.error(request, "E-mail ou mot de passe incorrect.")

    return render(request, 'gui/con_client.html', {
        'inscription_form': inscription_form,
        'connexion_form': connexion_form,
    })

def page_client(request):
    client_email = request.session.get('client_email')
    if not client_email:
        messages.error(request, "Veuillez vous connecter pour accéder à cette page.")
        return redirect("connexion_client")
    client = Client.objects.get(e_mail=client_email)
    modifc_form=ModificationClientForm(instance=client)
    afficherc_form=AffichageClientForm(instance=client)
    commander_form=CommandeClientForm()

    if request.method=='POST':
        # Cas 1 : Le bouton "Modifier" a été cliqué
        if 'btn_modification' in request.POST:
            modifc_form = ModificationClientForm(request.POST,instance=client)
            if modifc_form.is_valid():
                modifc_form.save()
                messages.success(request, "Informations mises à jour.")
                return redirect(request.path)
        # Cas 2 : Le bouton "Commander" a été cliqué
        elif 'btn_commande' in request.POST:
            commander_form=CommandeClientForm(request.POST)
            if commander_form.is_valid():
                if client.liste_noire:
                    messages.error(request, "Votre compte est bloqué, impossible de commander.")
                    return redirect(request.path)
                produit = commander_form.cleaned_data['produit']
                quantite = commander_form.cleaned_data['quantite']
                commentaires = commander_form.cleaned_data['commentaires'] or ""
                if quantite > produit.quantite_en_stock:
                    messages.error(request, f"Stock insuffisant ({produit.quantite_en_stock} disponibles).")
                    return redirect(request.path)
                else :
                    with transaction.atomic():
                        nouvelle_commande = Commande.objects.create(
                            date=date.today(),
                            commentaires=commentaires,
                            e_mail=client
                        )
                        ListeDArticles.objects.create(
                            n_commande=nouvelle_commande,
                            code_produit=produit,
                            quantite=quantite
                        )
                        LienEtat.objects.create(
                            date_heure=datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
                            id_etat_commande_id=1,
                            n_commande=nouvelle_commande
                        )
                        produit.quantite_en_stock -= quantite
                        produit.save()
                    messages.success(request, f"Commande n°{nouvelle_commande.n_commande} validée !")
                    return redirect(request.path)
        elif 'btn_list' in request.POST:
            return redirect('list/')
    # Récupérer toutes les commandes du client (de la plus récente à la plus ancienne)
    commandes_brutes = Commande.objects.filter(e_mail=client).order_by('-n_commande')
    liste_commandes = []

    for cmd in commandes_brutes:
        # Récupérer les lignes d'articles de la commande
        lignes_articles = ListeDArticles.objects.filter(n_commande=cmd).select_related('code_produit')

        # Calculer le prix total et formater la liste des produits
        prix_total = sum(ligne.code_produit.prix * ligne.quantite for ligne in lignes_articles)
        articles_str = ", ".join(f"{ligne.code_produit.nom_p} (x{ligne.quantite})" for ligne in lignes_articles)

        # Récupérer le dernier état de la commande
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

    return render(request, 'gui/menu_client.html', {
        'client': client,
        'modifc_form': modifc_form,
        'afficherc_form': afficherc_form,
        'commander_form': commander_form,
        'commandes': liste_commandes
    })


def auth_admin(request):
    connexion_form = ConnexionAdminForm()
    if 'btn_connexion' in request.POST:
        connexion_form = ConnexionAdminForm(request.POST)
        if connexion_form.is_valid():
            id = connexion_form.cleaned_data['ID']
            mdp = connexion_form.cleaned_data['mdp_admin']
            try:
                employe = Employe.objects.get(id_employe=id, mdp_employe=mdp)
                if employe.id_grade_id==2:
                    messages.error(request, "Vous n'etes pas admin.")
                    return redirect(request.path)
                request.session['ID'] = employe.id_employe
                return redirect('page_ad/')
            except Employe.DoesNotExist:
                messages.error(request, "ID ou mot de passe incorrect.")

    return render(request, 'gui/con_admin.html', {
        'connexion_form': connexion_form
    })

def page_admin(request):
    admin_id=request.session.get('ID')
    if not admin_id:
        messages.error(request, "Veuillez vous connecter pour accéder à cette page.")
        return redirect("connexion_admin")
    add_form=AjoutEmployeForm()
    mode_form=ModifEmployeForm()
    del_form=ModifEmployeForm()
    lstn_form=ListeNoireForm()

    if request.method == 'POST':
        if 'btn_ajout' in request.POST:
            add_form=AjoutEmployeForm(request.POST)
            if add_form.is_valid():
                add_form.save()
                messages.success(request, "Inscription réussie ! Nouvel employé ajouté.")
                return redirect(request.path)
        elif 'btn_liste' in request.POST:
            return redirect('liste/')
        elif 'btn_mode' in request.POST:
            mode_form=ModifEmployeForm(request.POST)
            if mode_form.is_valid():
                emp_id = mode_form.cleaned_data['ID']
                # Vérification que l'employé existe avant de rediriger
                if Employe.objects.filter(id_employe=emp_id).exists():
                    return redirect('modifier_employe', id_employe=emp_id)
                else:
                    messages.error(request, f"Aucun employé trouvé avec l'ID {emp_id}.")
        elif 'btn_del' in request.POST:
            del_form=ModifEmployeForm(request.POST)
            if del_form.is_valid():
                emp_id = del_form.cleaned_data['ID']
                if emp_id == admin_id:
                    messages.error(request, "Vous ne pouvez pas supprimer votre propre compte.")
                else:
                    try:
                        employe = Employe.objects.get(id_employe=emp_id)
                        nom = employe.nom_e
                        employe.delete()
                        messages.success(request, f"L'employé #{emp_id} ({nom}) a été supprimé.")
                        return redirect(request.path)
                    except Employe.DoesNotExist:
                        messages.error(request, f"Aucun employé trouvé avec l'ID {emp_id}.")
                    except ProtectedError:
                        messages.error(request, "Impossible de supprimer cet employé car il est lié à des commandes.")
        elif 'btn_lstn' in request.POST:
            lstn_form=ListeNoireForm(request.POST)
            if lstn_form.is_valid():
                email=lstn_form.cleaned_data['Email']
                try:
                    client = Client.objects.get(e_mail=email)
                    client.liste_noire= not client.liste_noire
                    client.save()
                    if client.liste_noire:
                        messages.success(request, f"Le client {email} a été ajouté à la liste noire.")
                    else:
                        messages.success(request, f"Le client {email} a été retiré de la liste noire.")
                    return redirect(request.path)
                except Client.DoesNotExist:
                    messages.error(request, f"Aucun client trouvé avec l'adresse {email}.")
        elif 'btn_commandes' in request.POST:
            return redirect('commandes/')




    return render(request, 'gui/menu_admin.html', {
        'add_employe_form': add_form,
        'mod_employe_form': mode_form,
        'del_employe_form': del_form,
        'lstn_form':lstn_form,
    })

def modif_empl(request, id_employe):
    if not request.session.get('ID'):
        messages.error(request, "Veuillez vous connecter pour accéder à cette page.")
        return redirect("connexion_admin")

    employe = get_object_or_404(Employe, id_employe=id_employe)
    form = AdminModificationEmployeForm(instance=employe)

    if request.method == 'POST':
        form = AdminModificationEmployeForm(request.POST, instance=employe)
        if form.is_valid():
            form.save()
            messages.success(request, f"Les informations de l'employé #{employe.id_employe} ({employe.nom_e}) ont été mises à jour.")
            return redirect('page_admin')

    return render(request, 'gui/modif_employe.html', {
        'form': form,
        'employe': employe
    })

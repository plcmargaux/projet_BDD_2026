from django.urls import path
from gui.views import auth_client, page_client, accueil, auth_admin, page_admin, modif_empl
from gui.forms import CommandList, EmployeList, CommandeList
urlpatterns = [
    path('', accueil, name='page_accueil'),
    path('con_cl/', auth_client,name='connexion_client'),
    path('con_cl/page_cl/', page_client, name='page_client'),
    path('con_cl/page_cl/list/',CommandList.as_view(),name="liste_commande"),
    path('con_ad/', auth_admin, name='connexion_admin'),
    path('con_ad/page_ad/', page_admin, name='page_admin'),
    path('con_ad/page_ad/liste/',EmployeList.as_view() , name='liste_employe'),
    path('con_ad/page_ad/commandes/', CommandeList.as_view(), name='liste_commandes_admin'),
    path('con_ad/page_ad/mode/<int:id_employe>/',modif_empl, name='modifier_employe')
]

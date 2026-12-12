from gui.models import Grade

grade_a_ajouter=[
    Grade(nom_du_grade="Admin"),
    Grade(nom_du_grade="Salarié"),
]
Grade.objects.bulk_create(grade_a_ajouter)
# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | 2534 |
| **Nom et prénom** | RAMANAMIDONA Andy Rodick Roberto |
| **Date** | 22/12/26 |
| **Durée réelle** | 1h30 |
| **Dépôt public** | https://github.com/AndyRdn04/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Rendu séance 1 22/12/26 21:08 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | . | ☐ |
| Formulaire HTML | ☐ | ☐ | . | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | . | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | . | ☐ |
| Tests responsive | ☐ | ☐ | . | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 5mn | 1 | correction de l'HTML et rajout des ligne | je n'avais jamais fait attention au balise du debut | generation de Html via "!" dans IDE |
|5mn | 2 | creation de la base HTML et copie des ligne completion des equipement |  |  |
| 50mn | 3 | appretisage dans la doc officile et application des classe de bootstrap |  |  |
| 20mn | 4 | capture d'ecran et correction du tableau |  |  |
| 20mn | 5 | creation de la page detail.html et changement de href de la liste |  |  |
|  | 6 | creation du style.css avec la chart de ITU puis integration dans les page |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` adapte la page à la largeur de l'écran du téléphone.
> `thead` contient les titres des colonnes, `tbody` les données : le tableau est plus
> clair et plus facile à styliser.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie l'élément dans la page (label, CSS, JavaScript). `name` est
> le nom envoyé au serveur : c'est lui qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : En dessous de 768 px, avec la classe `navbar-expand-md`.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  
- **Essai seul avant le prompt** (durée, résultat) :  
- **Prompt envoyé** :  
- **Réponse retenue** (résumé) :  
- **Réponse rejetée ou modifiée**, avec la raison :  
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :  
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :  
- **Essai seul avant le prompt** :  
- **Prompt envoyé** :  
- **Réponse retenue** :  
- **Réponse rejetée ou modifiée** :  
- **Vérification effectuée** :  
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  
- **Démarche suivie** :  creation style.css avec la charte de ITU changemant des bouton avec la couleur de ITU et integration du style.css dans la page html
- **Résultat** (captures dans `journal/seance-01/captures/`) :  
- **Limites constatées** : il y a d'autre couleur utiliser comme le jaune et le rouge qui n'est pas adapte au chart

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
- `<header>` : en-tête de la page
- `<nav>` : menu de navigation
- `<main>` : contenu principal
- `<footer>` : pied de page

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**

  Cliquer sur le texte active le champ, et les lecteurs d'écran annoncent son nom.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**

Le seuil `md` est à 768 px.
- **Écran de 500 px** : toute la largeur
- **Écran de 900 px** : la moitié de la ligne

**4\. Différence entre `container` et `container-fluid`**
- `container` : centré, avec une largeur maximale
- `container-fluid` : toujours 100 % de la largeur

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**

`style.css`, car il est chargé après Bootstrap. Exception : si Bootstrap a un sélecteur plus précis ou un `!important`.

**6\. Intérêt et coût d'un framework CSS**

- **Intérêt** : gain de temps, style cohérent et responsive
- **Coût** : fichier plus lourd à charger, classes à apprendre, sites qui se ressemblent

---

## 7\. Bilan

- **Une notion maintenant claire** :  
- **Une notion encore floue** :  
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) :  
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | . | ☐ |
| Formulaire HTML | ☐ | ☐ | . | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | . | ☐ |
| Grille Bootstrap | ☐ | ☐ | . | ☐ |
| Tests responsive | ☐ | ☐ | . | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur  
- [ ] Numéro ETU renseigné en tête de journal  
- [ ] Journal placé dans `journal/seance-01/` du dépôt public  
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [ ] Sources placées dans `seance-01/`, commits poussés  
- [ ] Tag `seance-01` créé et poussé
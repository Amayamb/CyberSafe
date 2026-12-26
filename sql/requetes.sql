-- =====================================================
-- PROJET CYBERSAFE
-- Fichier : requetes.sql
-- Description : Requêtes SQL pour gérer les incidents
-- =====================================================

-- =====================================================
-- REQUETE 1 : LISTE DES INCIDENTS
-- Objectif : Afficher tous les incidents avec le nom
-- de l'entreprise concernée.
-- Technique : INNER JOIN pour relier les deux tables.
-- =====================================================
SELECT
    incidents.id,
    incidents.titre,
    incidents.description,
    incidents.gravite,
    incidents.statut,
    incidents.date_incident,
    entreprises.nom AS entreprise
FROM incidents
INNER JOIN entreprises
ON incidents.entreprise_id = entreprises.id;

-- =====================================================
-- REQUETE 2 : FILTRAGE DES INCIDENTS CRITIQUES
-- Objectif : Afficher uniquement les incidents
-- dont le niveau de gravité est Critique.
-- Technique : WHERE pour filtrer les résultats.
-- =====================================================

SELECT *
FROM incidents
WHERE gravite = 'Critique';


-- =====================================================
-- REQUETE 3 : TRI DES INCIDENTS
-- Objectif : Afficher les incidents du plus récent
-- au plus ancien.
-- Technique : ORDER BY DESC pour trier les dates.
-- =====================================================

SELECT *
FROM incidents
ORDER BY date_incident DESC;


-- =====================================================
-- REQUETE 4 : RECHERCHE DES INCIDENTS
-- Objectif : Rechercher les incidents contenant
-- le mot phishing dans leur titre.
-- Technique : LIKE pour rechercher un mot.
-- =====================================================

SELECT *
FROM incidents
WHERE titre LIKE '%phishing%';


-- =====================================================
-- REQUETE 5 : STATISTIQUES PAR GRAVITE
-- Objectif : Compter le nombre d'incidents
-- pour chaque niveau de gravité.
-- Technique : GROUP BY pour regrouper les résultats
-- et COUNT(*) pour compter les incidents.
-- =====================================================

SELECT
    gravite,
    COUNT(*) AS nombre_incidents
FROM incidents
GROUP BY gravite;
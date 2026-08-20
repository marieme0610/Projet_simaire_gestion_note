<?php

require_once(dirname(__DIR__, 2) . "/Core/Database.php");
require_once(dirname(__DIR__, 2) . "/Core/Debug.php");
require_once(dirname(__DIR__) . "/Entity/Inscription.php");

class InscriptionRepository
{
 
    private static function filtrerListe(FilterSearch $filters, int $id_annee): array
    {
        $where = "i.anne_scolaire_id = :id_annee";
        $params = [
            'id_annee' => $id_annee
        ];

        if (!empty($filters->classe_id)) {
            $where .= " AND cl.id = :classe_id";
            $params['classe_id'] = $filters->classe_id;
        }

        if (!empty($filters->statut_id)) {
            $where .= " AND st.id = :statut_id";
            $params['statut_id'] = $filters->statut_id;
        }

        if (!empty($filters->search)) {
            $where .= " AND (
                LOWER(ev.nom) LIKE LOWER(:search)
                OR LOWER(ev.prenom) LIKE LOWER(:search)
                OR LOWER(ev.matricule) LIKE LOWER(:search)
                OR LOWER(tu.nom) LIKE LOWER(:search)
                OR LOWER(tu.prenom) LIKE LOWER(:search)
            )";

            $params['search'] = '%' . $filters->search . '%';
        }

        return [
            'where'  => $where,
            'params' => $params
        ];
    }


    public static function getInfoEleve(FilterSearch $filters, int $id_annee = 3, Pagable $pagination): array
    {
        $info = self::filtrerListe($filters, $id_annee);
        $where     = $info['where'];
        $params    = $info['params'];

        $offset = ($pagination->page - 1) * $pagination->limit ;
        // $offset = ($page - 1) * $limit;

        $sql = "SELECT
                    i.id AS ins_id,
                    tu.id AS tuteur_id,
                    ev.id AS eleve_id,
                    ev.prenom AS prenom_eleve,
                    ev.nom AS nom_eleve,
                    ev.matricule,
                    ev.date_naissance,
                    cl.id AS classe_id,
                    cl.nom_classe,
                    a.annee_interval,
                    cl.nom_niveau,
                    et.nom AS ecole,
                    tu.nom AS nom_tuteur,
                    tu.prenom AS prenom_tuteur,
                    tu.telephone AS telephone_tuteur,
                    st.id AS statut_id,
                    st.nom_statut

                FROM eleves ev

                INNER JOIN inscriptions i
                    ON ev.id = i.eleve_id

                INNER JOIN classes cl
                    ON cl.id = i.classe_id

                INNER JOIN etablissements et
                    ON i.etablissement = et.id

                INNER JOIN tuteurs tu
                    ON tu.id = ev.tuteur_id

                INNER JOIN statuts_inscriptions st
                    ON st.id = i.statut_id

                INNER JOIN anneScolaires a
                    ON a.id = i.anne_scolaire_id

                WHERE $where
                ORDER BY i.id DESC
                LIMIT :limit OFFSET :offset";

        $params['limit']  = $pagination->limit;
        $params['offset'] = $offset;

        $query = Database::executeQuery($sql, $params, false);
        // Debug::dd($query);
        $inscriptions = [];
        if ($query) {
           $inscriptions = array_map(fn($classe)=> Inscription::toEntity($classe),$query);
        }

        return $inscriptions;
    }

 
    public static function countInfoEleve( $filters, int $id_annee = 3): int
    {
        $info = self::filtrerListe($filters, $id_annee);
        $where     = $info['where'];
        $params    = $info['params'];

        $sql = "SELECT COUNT(i.id) AS total
                FROM eleves ev
                INNER JOIN inscriptions i ON ev.id = i.eleve_id
                INNER JOIN classes cl ON cl.id = i.classe_id
                INNER JOIN etablissements et ON i.etablissement = et.id
                INNER JOIN tuteurs tu ON tu.id = ev.tuteur_id
                INNER JOIN statuts_inscriptions st ON st.id = i.statut_id
                INNER JOIN anneScolaires a ON a.id = i.anne_scolaire_id
                WHERE $where";

        $result = Database::executeQuery($sql, $params, true);


        return (int) ($result->total ?? 0);
    }
}
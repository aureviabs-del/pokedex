<?php
// Étape 6 : les règles de l'équipe, vérifiées par le serveur. Ce sont les règles de lundi, en PHP.

const TEAM_MAX = 6;

/**
 * Fourni : l'équipe rangée dans la session, les id dans l'ordre où ils ont été ajoutés.
 * @return int[]
 */
function getTeam(): array
{
    return $_SESSION['team'] ?? [];
}

/**
 * Le nom français d'un Pokémon, ou null si cet id n'existe pas (requête préparée).
 */
function findPokemonName(PDO $db, int $id): ?string
{
    $statement = $db->prepare('SELECT name FROM pokemon WHERE id = :id');
    $statement->execute(['id' => $id]);
    $name = $statement->fetchColumn();

    if ($name === false) {
        return null;
    }
    return $name;
}

/**
 * Ajoute un Pokémon à l'équipe de la session, si les règles le permettent.
 * @return array{ok: bool, message: string}
 */
function addToTeam(PDO $db, int $id): array
{
    $name = findPokemonName($db, $id);
    if ($name === null) {
        return ['ok' => false, 'message' => "Ce Pokémon n'existe pas."];
    }
    if (in_array($id, getTeam(), true)) {
        return ['ok' => false, 'message' => "$name est déjà dans votre équipe."];
    }
    if (count(getTeam()) >= TEAM_MAX) {
        return ['ok' => false, 'message' => 'Équipe complète (' . TEAM_MAX . '/' . TEAM_MAX . ') : retirez un Pokémon depuis Mon équipe.'];
    }

    $team = getTeam();
    $team[] = $id;
    $_SESSION['team'] = $team;
    return ['ok' => true, 'message' => "$name rejoint votre équipe !"];
}

/**
 * Retire un Pokémon de l'équipe de la session, sans trou dans les index.
 */
function removeFromTeam(int $id): void
{
    $_SESSION['team'] = array_values(array_filter(getTeam(), fn (int $teamId) => $teamId !== $id));
}
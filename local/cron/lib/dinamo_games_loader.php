<?php

use Module\Project\Controller\Api;

function updateDinamoGames(string $competitionId, string $teamName = 'Динамо-Анапа'): array
{
    $section = Module\Project\Helpers\Utils::getEventToXml_id($competitionId);
    if (!$section) {
        return ['created' => 0, 'updated' => 0, 'failed' => 0, 'error' => 'Раздел не найден'];
    }

    $games = [];
    $offset = 0;
    $limit = 1000;
    $seenPages = [];

    for ($page = 0; $page < 15; $page++) {
        $pageGames = Api::gameAction($competitionId, '', '&multi=0&offset=' . $offset, $limit);
        if (!$pageGames) {
            break;
        }

        $first = reset($pageGames);
        $last = end($pageGames);
        $pageKey = md5(count($pageGames) . ':' . ($first->ulid ?? '') . ':' . ($last->ulid ?? ''));
        if (isset($seenPages[$pageKey])) {
            break;
        }
        $seenPages[$pageKey] = true;

        foreach ($pageGames as $game) {
            if (($game->TeamA_title ?? '') === $teamName || ($game->TeamB_title ?? '') === $teamName) {
                $games[$game->ulid] = $game;
            }
        }
        $offset += count($pageGames);
    }

    $result = ['created' => 0, 'updated' => 0, 'failed' => 0, 'error' => ''];
    foreach ($games as $game) {
        $teamA = Module\Project\Helpers\Utils::getTeamByXmlId($game->TeamA_ulid ?? '', $game->TeamA_title ?? '');
        $teamB = Module\Project\Helpers\Utils::getTeamByXmlId($game->TeamB_ulid ?? '', $game->TeamB_title ?? '');
        $dateRaw = $game->gameDate_msk ?: ($game->gameDate_str ?? '');
        $rounds = [];
        foreach (($game->rounds ?? []) as $round) {
            $rounds[] = ($round->teamAScore ?? '') . ':' . ($round->teamBScore ?? '');
        }
        $score = ($game->teamAScore ?? '') . ':' . ($game->teamBScore ?? '');
        if ($score === '0:0' && !$rounds) $score = '';

        $fields = [
            'NAME' => ($game->TeamA_longtitle ?? $game->TeamA_title ?? '') . '-' . ($game->TeamB_longtitle ?? $game->TeamB_title ?? ''),
            'XML_ID' => $game->ulid,
            'CODE' => $game->ulid,
            'IBLOCK_SECTION_ID' => $section['ID'],
            'PROPERTY_VALUES' => [
                'TEAM_H' => $teamA['ID'] ?? 0,
                'TEAM_H_SERVICE' => ($game->TeamA_title ?? '') . ' | ' . ($game->TeamA_ulid ?? ''),
                'TEAM_G' => $teamB['ID'] ?? 0,
                'TEAM_G_SERVICE' => ($game->TeamB_title ?? '') . ' | ' . ($game->TeamB_ulid ?? ''),
                'DATE' => $dateRaw ? date('d.m.Y H:i:s', strtotime($dateRaw)) : '',
                'PLACE' => trim('г. ' . ($game->City_title ?? '') . ' ' . ($game->arena_id ?? '')),
                'BATTLE' => $game->title ?? '',
                'SET' => implode('|', $rounds),
                'SCORE' => $score,
            ],
        ];

        $existing = Module\Project\Helpers\Utils::getGameToXml_id($game->ulid);
        if ($existing) {
            Module\Project\Helpers\Utils::updateGame($existing['ID'], $fields);
            $result['updated']++;
        } elseif (Module\Project\Helpers\Utils::setGame($fields)) {
            $result['created']++;
        } else {
            $result['failed']++;
        }
    }
    return $result;
}

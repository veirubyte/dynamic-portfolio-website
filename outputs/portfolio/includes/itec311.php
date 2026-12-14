<?php
declare(strict_types=1);

function itec311Entries(): array {
    return query(
        "SELECT e.*, COUNT(i.id) AS item_count
         FROM itec311_entries e
         LEFT JOIN itec311_items i ON i.entry_id = e.id
         GROUP BY e.id
         ORDER BY FIELD(e.term, 'Finals', 'Midterms') ASC, e.sort_order DESC, e.id DESC"
    )->fetchAll();
}

function itec311EntryById(int $id): ?array {
    $row = query('SELECT * FROM itec311_entries WHERE id=?', [$id])->fetch();
    return $row ?: null;
}

function itec311ItemsForEntry(int $entryId): array {
    return query(
        'SELECT * FROM itec311_items WHERE entry_id=? ORDER BY sort_order ASC, item_number ASC, id ASC',
        [$entryId]
    )->fetchAll();
}

function itec311CoursePayload(): array {
    $entries = query(
        "SELECT * FROM itec311_entries ORDER BY FIELD(term, 'Finals', 'Midterms') ASC, sort_order DESC, id DESC"
    )->fetchAll();
    if (!$entries) return [];

    $byEntry = [];
    foreach (query('SELECT * FROM itec311_items ORDER BY entry_id ASC, sort_order ASC, item_number ASC, id ASC')->fetchAll() as $item) {
        $entryId = (int)$item['entry_id'];
        $entry = [
            'label' => $item['label'],
            'problem' => $item['problem'],
            'source' => $item['source_code'],
        ];
        if ($item['item_number'] !== null) $entry['number'] = (int)$item['item_number'];
        if ($item['output_text'] !== null && $item['output_text'] !== '') $entry['output'] = $item['output_text'];
        if ($item['note'] !== null && $item['note'] !== '') $entry['note'] = $item['note'];
        if ($item['images_json']) {
            $decoded = json_decode((string)$item['images_json'], true);
            if (is_array($decoded) && $decoded) $entry['images'] = $decoded;
        }
        if ($item['image_path']) $entry['image'] = $item['image_path'];
        $byEntry[$entryId][] = $entry;
    }

    $result = [];
    foreach ($entries as $e) {
        $id = (int)$e['id'];
        $record = [
            'term' => $e['term'],
            'slug' => $e['slug'],
            'title' => $e['title'],
            'posted' => $e['posted'],
            'kind' => $e['kind'],
            'items' => $byEntry[$id] ?? [],
        ];
        if ($e['due']) $record['due'] = $e['due'];
        if ($e['pdf']) $record['pdf'] = $e['pdf'];
        if ($e['css_code']) $record['css'] = $e['css_code'];
        if ($e['item_kind'] && $e['item_kind'] !== 'Problem') $record['itemKind'] = $e['item_kind'];
        if ($e['item_unit'] && $e['item_unit'] !== 'problems') $record['itemUnit'] = $e['item_unit'];
        $result[] = $record;
    }
    return $result;
}

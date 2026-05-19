<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/master_crud_config.php';

if (!defined('MASTER_CRUD_ENTITY')) {
    http_response_code(500);
    exit('Missing MASTER_CRUD_ENTITY.');
}

$config = master_crud_config(MASTER_CRUD_ENTITY);
$errorMessage = '';
$record = [];

function master_crud_js_redirect(string $url, string $message = ''): never
{
    echo '<script>';
    if ($message !== '') {
        echo 'alert(' . json_encode($message, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ');';
    }
    echo 'window.location.href=' . json_encode($url, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';
    echo '</script>';
    exit;
}

function master_crud_read_key_values(array $source, array $keys, string $prefix = ''): array
{
    $values = [];
    foreach ($keys as $key) {
        $param = (string) ($key['param'] ?? '');
        $values[$param] = master_crud_normalize($source[$prefix . $param] ?? '');
    }

    return $values;
}

function master_crud_has_missing_keys(array $keyValues): bool
{
    foreach ($keyValues as $value) {
        if ($value === '') {
            return true;
        }
    }

    return false;
}

function master_crud_where_clause(array $keys): string
{
    return implode(
        ' AND ',
        array_map(
            static fn(array $key): string => $key['column'] . ' = ?',
            $keys
        )
    );
}

function master_crud_bind_params(mysqli_stmt $stmt, array $params): void
{
    if ($params === []) {
        return;
    }

    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}

function master_crud_field_value(array $field, array $record): string
{
    if (($field['type'] ?? 'text') === 'password') {
        return '';
    }

    return (string) ($record[$field['column']] ?? '');
}

function master_crud_input_type(array $field): string
{
    return match ($field['type'] ?? 'text') {
        'email' => 'email',
        'number' => 'number',
        'date' => 'date',
        'password' => 'password',
        default => 'text',
    };
}

$keyValues = master_crud_read_key_values($_GET, $config['keys']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $originalKeys = master_crud_read_key_values($_POST, $config['keys'], '__original_');
    $record = [];
    $setClauses = [];
    $updateParams = [];

    if (master_crud_has_missing_keys($originalKeys)) {
        $errorMessage = 'The original record key is missing.';
    } else {
        foreach ($config['fields'] as $field) {
            $column = (string) $field['column'];
            $type = (string) ($field['type'] ?? 'text');
            $required = (bool) ($field['required'] ?? false);
            $keepIfBlank = (bool) ($field['keep_if_blank'] ?? false);
            $blankAsNull = (bool) ($field['blank_as_null'] ?? false);

            $rawValue = master_crud_normalize($_POST[$column] ?? '');
            $record[$column] = $type === 'password' ? '' : $rawValue;

            if ($type === 'password' && $keepIfBlank && $rawValue === '') {
                continue;
            }

            if ($required && $rawValue === '') {
                $errorMessage = $field['label'] . ' is required.';
                break;
            }

            if ($type === 'select' && $rawValue !== '') {
                $allowedValues = array_map(
                    static fn(array $option): string => (string) ($option['value'] ?? ''),
                    master_crud_field_options($conn, $field)
                );
                if ($allowedValues !== [] && !in_array($rawValue, $allowedValues, true)) {
                    $errorMessage = 'Invalid value selected for ' . $field['label'] . '.';
                    break;
                }
            }

            $dbValue = $rawValue;
            if ($type === 'password' && !empty($field['hash'])) {
                $dbValue = password_hash($rawValue, PASSWORD_DEFAULT);
            } elseif ($blankAsNull && $rawValue === '') {
                $dbValue = null;
            }

            $setClauses[] = $column . ' = ?';
            $updateParams[] = $dbValue;
        }
    }

    if ($errorMessage === '') {
        if ($setClauses === []) {
            $errorMessage = 'Nothing was changed.';
        } else {
            $sql = 'UPDATE ' . $config['table'] . ' SET ' . implode(', ', $setClauses) . ' WHERE ' . master_crud_where_clause($config['keys']);
            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                $errorMessage = 'Could not prepare the update query.';
            } else {
                $params = array_merge($updateParams, array_values($originalKeys));
                master_crud_bind_params($stmt, $params);
                $ok = $stmt->execute();
                $stmt->close();

                if ($ok) {
                    $conn->close();
                    master_crud_js_redirect($config['redirect'], $config['label'] . ' updated successfully.');
                }

                $errorMessage = 'Failed to update the record.';
            }
        }
    }

    $keyValues = $originalKeys;
}

if ($record === [] && $errorMessage === '') {
    if (master_crud_has_missing_keys($keyValues)) {
        $errorMessage = 'No record key was provided.';
    } else {
        $sql = 'SELECT * FROM ' . $config['table'] . ' WHERE ' . master_crud_where_clause($config['keys']) . ' LIMIT 1';
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $errorMessage = 'Could not prepare the lookup query.';
        } else {
            master_crud_bind_params($stmt, array_values($keyValues));
            $stmt->execute();
            $result = $stmt->get_result();
            $record = $result ? ($result->fetch_assoc() ?: []) : [];
            $stmt->close();

            if ($record === []) {
                $errorMessage = 'No matching record was found.';
            }
        }
    }
}

include_once __DIR__ . '/header.php';
?>
<div id="layoutSidenav">
    <?php include_once __DIR__ . '/sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
                    <h2 class="mb-0">Edit <?= h($config['label']) ?></h2>
                    <a href="<?= h($config['redirect']) ?>" class="btn btn-outline-secondary">Back</a>
                </div>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger"><?= h($errorMessage) ?></div>
                <?php endif; ?>

                <?php if ($record !== []): ?>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php foreach ($config['keys'] as $key): ?>
                                    <input type="hidden" name="__original_<?= h($key['param']) ?>" value="<?= h((string) ($keyValues[$key['param']] ?? '')) ?>">
                                <?php endforeach; ?>

                                <div class="row g-3">
                                    <?php foreach ($config['fields'] as $field): ?>
                                        <?php
                                        $fieldOptions = master_crud_field_options($conn, $field);
                                        $fieldValue = master_crud_field_value($field, $record);
                                        $wrapperClass = (string) ($field['wrapper_class'] ?? (($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-md-6'));
                                        ?>
                                        <div class="<?= h($wrapperClass) ?>">
                                            <label class="form-label" for="<?= h($field['column']) ?>"><?= h($field['label']) ?></label>
                                            <?php if (($field['type'] ?? 'text') === 'select'): ?>
                                                <select class="form-select" id="<?= h($field['column']) ?>" name="<?= h($field['column']) ?>" <?= !empty($field['required']) ? 'required' : '' ?>>
                                                    <option value="">Select <?= h($field['label']) ?></option>
                                                    <?php foreach ($fieldOptions as $option): ?>
                                                        <?php $optionValue = (string) ($option['value'] ?? ''); ?>
                                                        <option value="<?= h($optionValue) ?>" <?= $fieldValue === $optionValue ? 'selected' : '' ?>><?= h((string) ($option['label'] ?? $optionValue)) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php elseif (($field['type'] ?? 'text') === 'textarea'): ?>
                                                <textarea class="form-control" id="<?= h($field['column']) ?>" name="<?= h($field['column']) ?>" rows="4" <?= !empty($field['required']) ? 'required' : '' ?>><?= h($fieldValue) ?></textarea>
                                            <?php else: ?>
                                                <input
                                                    type="<?= h(master_crud_input_type($field)) ?>"
                                                    class="form-control"
                                                    id="<?= h($field['column']) ?>"
                                                    name="<?= h($field['column']) ?>"
                                                    value="<?= h($fieldValue) ?>"
                                                    <?= isset($field['step']) ? 'step="' . h((string) $field['step']) . '"' : '' ?>
                                                    <?= !empty($field['required']) ? 'required' : '' ?>
                                                    <?= ($field['type'] ?? 'text') === 'password' ? 'autocomplete="new-password"' : '' ?>
                                                >
                                            <?php endif; ?>
                                            <?php if (!empty($field['help'])): ?>
                                                <div class="form-text"><?= h((string) $field['help']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
        <?php include_once __DIR__ . '/footer.php'; ?>
    </div>
</div>
<?php $conn->close(); ?>

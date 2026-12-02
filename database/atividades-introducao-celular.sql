-- Importe no banco local após upgrade-eda.sql.
INSERT INTO activities (lesson_id, title, prompt, choices, correct_answer, points, is_active)
SELECT l.id, review.title, review.prompt, review.choices, review.correct_answer, 10, 1
FROM lessons AS l
JOIN (
    SELECT 'introducao-ao-celular' AS slug,
           'Ligue o celular' AS title,
           'O celular está desligado. Qual botão você deve manter pressionado para ligá-lo?' AS prompt,
           CONCAT('O botão de volume.', CHAR(10), 'O botão de ligar.', CHAR(10), 'O ícone da câmera.') AS choices,
           'O botão de ligar.' AS correct_answer
    UNION ALL
    SELECT 'conhecendo-a-tela', 'Abra um aplicativo',
           'Como você abre um aplicativo que aparece na tela inicial?',
           CONCAT('Toque no ícone do aplicativo.', CHAR(10), 'Deslize sobre a tela sem tocar no ícone.', CHAR(10), 'Aperte o botão de volume.'),
           'Toque no ícone do aplicativo.'
    UNION ALL
    SELECT 'fazendo-uma-ligacao', 'Use o teclado do telefone',
           'Onde você digita um número para fazer uma ligação?',
           CONCAT('No aplicativo da câmera.', CHAR(10), 'Nas configurações de tela.', CHAR(10), 'No teclado do aplicativo Telefone.'),
           'No teclado do aplicativo Telefone.'
    UNION ALL
    SELECT 'salvando-contatos', 'Adicione um contato',
           'Você quer guardar o telefone de uma pessoa para encontrá-lo depois. O que deve fazer?',
           CONCAT('Aumentar o volume da chamada.', CHAR(10), 'Criar um contato com o nome e o número da pessoa.', CHAR(10), 'Apagar o histórico de chamadas.'),
           'Criar um contato com o nome e o número da pessoa.'
    UNION ALL
    SELECT 'revisao-da-aula', 'Ligue para um contato salvo',
           'Qual é o caminho para ligar para alguém cujo número já está salvo?',
           CONCAT('Abra os contatos, escolha a pessoa e toque em ligar.', CHAR(10), 'Abra a câmera e escolha o nome da pessoa.', CHAR(10), 'Abra as configurações e altere o volume.'),
           'Abra os contatos, escolha a pessoa e toque em ligar.'
) AS review ON review.slug = l.slug
WHERE NOT EXISTS (
    SELECT 1 FROM activities AS a WHERE a.lesson_id = l.id AND a.title = review.title
);

-- Execute uma vez no banco eda_database para habilitar fotos de perfil.
ALTER TABLE users
    ADD COLUMN profile_image VARCHAR(255) NULL;

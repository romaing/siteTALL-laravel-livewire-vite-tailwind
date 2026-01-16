CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "events"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "description" text,
  "startDate" datetime not null,
  "endDate" datetime,
  "location" varchar,
  "address" varchar,
  "city" varchar,
  "department" varchar check("department" in('14', '27', '50', '61', '76', '02', '10', '28', '45', '51', '52', '53', '72', '78', '91', '95')),
  "coordinates" text,
  "price" numeric,
  "danceType" varchar check("danceType" in('rock', 'salsa', 'tango', 'valse', 'chachacha', 'rumba')),
  "organizer" varchar,
  "source" varchar check("source" in('eventbrite', 'meetup', 'scraping', 'manual')),
  "sourceUrl" varchar,
  "imageUrl" varchar,
  "collectedAt" datetime not null,
  "validated" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "stages"(
  "id" integer primary key autoincrement not null,
  "titre" varchar not null,
  "description" text not null,
  "programme" text,
  "date_debut" datetime not null,
  "date_fin" datetime not null,
  "lieu" varchar not null,
  "adresse" varchar not null,
  "ville" varchar not null,
  "code_postal" varchar not null,
  "capacite" integer not null,
  "places_disponibles" integer not null,
  "prix" numeric not null,
  "niveau" varchar check("niveau" in('debutant', 'intermediaire', 'avance', 'tous_niveaux')) not null,
  "types_danse" text not null,
  "photo_url" varchar,
  "statut" varchar check("statut" in('a_venir', 'ouvert', 'complet', 'annule')) not null default 'a_venir',
  "hebergement_disponible" tinyint(1) not null default '0',
  "infos_hebergement" text,
  "repas_inclus" tinyint(1) not null default '0',
  "infos_repas" text,
  "professeur_id" integer,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("professeur_id") references "professeurs"("id")
);
CREATE TABLE IF NOT EXISTS "inscriptions"(
  "id" integer primary key autoincrement not null,
  "stage_id" integer,
  "cours_id" integer,
  "user_id" integer not null,
  "nom" varchar not null,
  "prenom" varchar not null,
  "email" varchar not null,
  "telephone" varchar not null,
  "date_naissance" date not null,
  "adresse" varchar not null,
  "ville" varchar not null,
  "code_postal" varchar not null,
  "statut" varchar check("statut" in('en_attente', 'confirme', 'annule')) not null default 'en_attente',
  "montant_total" numeric not null,
  "montant_paye" numeric not null default '0',
  "hebergement_souhaite" tinyint(1) not null default '0',
  "repas_souhaite" tinyint(1) not null default '0',
  "informations_medicales" text,
  "remarques" text,
  "date_inscription" datetime not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("stage_id") references "stages"("id"),
  foreign key("cours_id") references "cours"("id"),
  foreign key("user_id") references "users"("id")
);
CREATE TABLE IF NOT EXISTS "paiements"(
  "id" integer primary key autoincrement not null,
  "inscription_id" integer not null,
  "montant" numeric not null,
  "date_paiement" datetime not null,
  "methode" varchar check("methode" in('stripe', 'paypal', 'virement', 'espece', 'cheque')) not null,
  "stripe_payment_intent_id" varchar,
  "statut" varchar check("statut" in('en_attente', 'succes', 'echec', 'rembourse')) not null default 'en_attente',
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("inscription_id") references "inscriptions"("id")
);
CREATE TABLE IF NOT EXISTS "media"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "file_name" varchar not null,
  "mime_type" varchar not null,
  "path" varchar not null,
  "disk" varchar not null default 'public',
  "file_size" integer not null,
  "collection" varchar,
  "metadata" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "faqs"(
  "id" integer primary key autoincrement not null,
  "question" varchar not null,
  "answer" text not null,
  "icon" varchar,
  "order" integer not null default '0',
  "active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "contacts"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "phone" varchar,
  "subject" varchar,
  "message" text not null,
  "read" tinyint(1) not null default '0',
  "read_at" datetime,
  "admin_notes" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "cours_professeur"(
  "id" integer primary key autoincrement not null,
  "cours_id" integer not null,
  "professeur_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("cours_id") references "cours"("id") on delete cascade,
  foreign key("professeur_id") references "professeurs"("id") on delete cascade
);
CREATE UNIQUE INDEX "cours_professeur_cours_id_professeur_id_unique" on "cours_professeur"(
  "cours_id",
  "professeur_id"
);
CREATE TABLE IF NOT EXISTS "cours"(
  "id" integer primary key autoincrement not null,
  "titre" varchar not null,
  "description" text not null,
  "type_danse" varchar not null,
  "niveau" varchar not null,
  "jour_semaine" varchar not null,
  "heure_debut" time not null,
  "heure_fin" time not null,
  "lieu" varchar not null,
  "adresse" varchar not null,
  "ville" varchar not null,
  "code_postal" varchar not null,
  "prix_mensuel" numeric not null,
  "prix_essai" numeric,
  "actif" tinyint(1) not null default('1'),
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "professeurs"(
  "id" integer primary key autoincrement not null,
  "nom" varchar not null,
  "prenom" varchar not null,
  "email" varchar not null,
  "telephone" varchar,
  "biographie" text not null,
  "specialites" text not null,
  "actif" tinyint(1) not null default('1'),
  "created_at" datetime,
  "updated_at" datetime,
  "media_id" integer,
  foreign key("media_id") references "media"("id") on delete set null
);
CREATE UNIQUE INDEX "professeurs_email_unique" on "professeurs"("email");
CREATE TABLE IF NOT EXISTS "tarifs"(
  "id" integer primary key autoincrement not null,
  "nom" varchar not null,
  "description" text,
  "prix" numeric not null,
  "duree_mois" integer not null default '1',
  "type_danse" varchar,
  "niveau" varchar,
  "actif" tinyint(1) not null default '1',
  "places_disponibles" integer,
  "date_debut" date,
  "date_fin" date,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "messages"(
  "id" integer primary key autoincrement not null,
  "nom" varchar not null,
  "email" varchar not null,
  "telephone" varchar,
  "sujet" varchar not null,
  "message" text not null,
  "statut" varchar check("statut" in('non_lu', 'lu', 'repondu')) not null default 'non_lu',
  "ip_address" varchar,
  "user_agent" text,
  "notes_admin" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "slides"(
  "id" integer primary key autoincrement not null,
  "title" varchar not null,
  "description" text not null,
  "image_url" varchar,
  "badge" varchar,
  "button_text" varchar not null,
  "button_link" varchar not null,
  "background_color" varchar not null default '#000000',
  "order" integer not null default '0',
  "active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "soirees"(
  "id" integer primary key autoincrement not null,
  "titre" varchar not null,
  "description" text not null,
  "date" date not null,
  "heure_debut" datetime not null,
  "heure_fin" datetime not null,
  "lieu" varchar not null,
  "adresse" text,
  "ville" varchar,
  "code_postal" varchar,
  "capacite" integer,
  "places_disponibles" integer,
  "prix" numeric,
  "theme" varchar,
  "dj_invite" varchar,
  "programme" text,
  "photo_url" varchar,
  "statut" varchar check("statut" in('brouillon', 'ouvert', 'complet', 'annule', 'termine')) not null default 'brouillon',
  "types_danse" text,
  "professeurs_ids" text,
  "covoiturage_organise" tinyint(1) not null default '0',
  "infos_covoiturage" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "dances"(
  "id" integer primary key autoincrement not null,
  "slug" varchar not null,
  "title" varchar not null,
  "description" text not null,
  "history" text,
  "characteristics" text,
  "program" text,
  "image" varchar,
  "tempo" varchar,
  "style" varchar,
  "level" varchar,
  "ambiance" varchar,
  "active" tinyint(1) not null default('1'),
  "order" integer not null default('0'),
  "created_at" datetime,
  "updated_at" datetime,
  "media_id" integer,
  foreign key("media_id") references "media"("id") on delete set null
);
CREATE UNIQUE INDEX "dances_slug_unique" on "dances"("slug");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2026_01_07_000000_create_events_table',2);
INSERT INTO migrations VALUES(5,'2026_01_08_001344_create_stages_table',3);
INSERT INTO migrations VALUES(6,'2026_01_08_001346_create_cours_table',3);
INSERT INTO migrations VALUES(7,'2026_01_08_001347_create_professeurs_table',3);
INSERT INTO migrations VALUES(8,'2026_01_08_001348_create_inscriptions_table',3);
INSERT INTO migrations VALUES(9,'2026_01_08_001349_create_paiements_table',3);
INSERT INTO migrations VALUES(10,'2026_01_08_141758_create_dances_table',4);
INSERT INTO migrations VALUES(11,'2026_01_08_193001_create_slides_table',5);
INSERT INTO migrations VALUES(12,'2026_01_08_205150_create_media_table',6);
INSERT INTO migrations VALUES(13,'2026_01_08_212439_create_faqs_table',7);
INSERT INTO migrations VALUES(14,'2026_01_08_212631_create_contacts_table',8);
INSERT INTO migrations VALUES(15,'2026_01_08_225914_create_cours_professeur_table',9);
INSERT INTO migrations VALUES(16,'2026_01_08_225954_remove_professeur_id_from_cours_table',10);
INSERT INTO migrations VALUES(17,'2026_01_08_230350_add_media_id_to_professeurs_table',11);
INSERT INTO migrations VALUES(18,'2026_01_08_234456_create_tarifs_table',12);
INSERT INTO migrations VALUES(20,'2026_01_09_001724_create_messages_table',13);
INSERT INTO migrations VALUES(21,'2026_01_09_020507_create_slides_table',14);
INSERT INTO migrations VALUES(22,'2026_01_09_112142_create_soirees_table',15);
INSERT INTO migrations VALUES(23,'2026_01_09_183143_add_media_id_to_dances_table',16);

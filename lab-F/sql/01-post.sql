-- create table post
-- (
--     id      integer not null
--         constraint post_pk
--             primary key autoincrement,
--     subject text not null,
--     content text not null
-- );
create table imagePost
(
    id integer not null
        constraint imagePost_pk
            primary key autoincrement,
    imageUrl text not null,
    caption text not null,
    content test not null
);
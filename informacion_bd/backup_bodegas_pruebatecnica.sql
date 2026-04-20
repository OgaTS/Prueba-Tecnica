--
-- PostgreSQL database dump
--

\restrict 7QgyGY2jEGTf6jfXYNSBYBEiynNRtP2NwBCgfE79JpOlzv9uGLwD0S84kwrSe0w

-- Dumped from database version 18.3
-- Dumped by pg_dump version 18.3

-- Started on 2026-04-20 10:14:53

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 221 (class 1259 OID 16412)
-- Name: bodega_encargado; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bodega_encargado (
    bodega_codigo character varying(5) NOT NULL,
    encargado_run character varying(20) NOT NULL
);


ALTER TABLE public.bodega_encargado OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 16389)
-- Name: bodegas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bodegas (
    codigo character varying(5) NOT NULL,
    nombre character varying(100) NOT NULL,
    direccion text,
    dotacion integer,
    estado character varying(100) DEFAULT 'Activada'::character varying,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.bodegas OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 16400)
-- Name: encargados; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.encargados (
    run character varying(20) NOT NULL,
    nombre character varying(100) NOT NULL,
    primer_apellido character varying(100) NOT NULL,
    segundo_apellido character varying(100) NOT NULL,
    direccion text,
    telefono character varying(50) NOT NULL
);


ALTER TABLE public.encargados OWNER TO postgres;

--
-- TOC entry 4921 (class 0 OID 16412)
-- Dependencies: 221
-- Data for Name: bodega_encargado; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bodega_encargado (bodega_codigo, encargado_run) FROM stdin;
00002	11111111-1
00002	22222222-2
00333	22222222-2
00333	33333333-3
\.


--
-- TOC entry 4919 (class 0 OID 16389)
-- Dependencies: 219
-- Data for Name: bodegas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bodegas (codigo, nombre, direccion, dotacion, estado, fecha_creacion) FROM stdin;
00002	San Antonio	Antonio llFF	4	Activada	2026-04-19 09:54:38.757143
00333	Jorge 	Colina	2	Desactivada	2026-04-19 09:54:53.200196
\.


--
-- TOC entry 4920 (class 0 OID 16400)
-- Dependencies: 220
-- Data for Name: encargados; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.encargados (run, nombre, primer_apellido, segundo_apellido, direccion, telefono) FROM stdin;
11111111-1	Jorge	Pacheco	Perez	Calle Falsa 123	+56911111111
22222222-2	Roberto	Pacheco	Gomez	Avenida Siempre Viva 742	+56922222222
33333333-3	Ricardo	Pacheco	Perez	Calle numero 1 AV	+56933333333
\.


--
-- TOC entry 4769 (class 2606 OID 16418)
-- Name: bodega_encargado bodega_encargado_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bodega_encargado
    ADD CONSTRAINT bodega_encargado_pkey PRIMARY KEY (bodega_codigo, encargado_run);


--
-- TOC entry 4765 (class 2606 OID 16399)
-- Name: bodegas bodegas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bodegas
    ADD CONSTRAINT bodegas_pkey PRIMARY KEY (codigo);


--
-- TOC entry 4767 (class 2606 OID 16411)
-- Name: encargados encargados_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.encargados
    ADD CONSTRAINT encargados_pkey PRIMARY KEY (run);


--
-- TOC entry 4770 (class 2606 OID 16419)
-- Name: bodega_encargado bodega_encargado_bodega_codigo_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bodega_encargado
    ADD CONSTRAINT bodega_encargado_bodega_codigo_fkey FOREIGN KEY (bodega_codigo) REFERENCES public.bodegas(codigo) ON DELETE CASCADE;


--
-- TOC entry 4771 (class 2606 OID 16424)
-- Name: bodega_encargado bodega_encargado_encargado_run_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bodega_encargado
    ADD CONSTRAINT bodega_encargado_encargado_run_fkey FOREIGN KEY (encargado_run) REFERENCES public.encargados(run) ON DELETE CASCADE;


-- Completed on 2026-04-20 10:14:54

--
-- PostgreSQL database dump complete
--

\unrestrict 7QgyGY2jEGTf6jfXYNSBYBEiynNRtP2NwBCgfE79JpOlzv9uGLwD0S84kwrSe0w


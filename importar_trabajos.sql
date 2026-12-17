-- Importación de 11 trabajos únicos de ESIQUE. No crea ni modifica usuarios.
USE esiqie_catalogo;
-- Ejecutar después de tener creada la estructura de database.sql.
-- Las fechas que solo indican mes/año se guardan provisionalmente el día 1.

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA IMPLEMENTACIÓN DEL USO DE ESCOMBROS RECICLADOS EN LA FABRICACIÓN DE TABIQUES', 'Evaluación técnico-económica del aprovechamiento de escombros reciclados para fabricar tabiques. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la implementación del uso de escombros reciclados en la fabricación de tabiques', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '695b8a40183c6_E5 - Uso de escombros reciclados en la fabricación de tabiques.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '695b8a40183c6_E5 - Uso de escombros reciclados en la fabricación de tabiques.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'SISTEMA DE ESCRITORIO MODULAR ELEVABLE CON GESTIÓN DE CABLES Y SOLUCIONES DE ALMACENAMIENTO', 'Diseño y evaluación de un sistema de escritorio modular elevable que integra gestión de cables y soluciones de almacenamiento. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, sistema de escritorio modular elevable con gestión de cables y soluciones de almacenamiento', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '6965d6b98ccd7_E7-Escritorio elevable.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '6965d6b98ccd7_E7-Escritorio elevable.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA FABRICACIÓN Y DISTRIBUCIÓN DE CERVEZA ARTESANAL EN LA REGIÓN CENTRO DE MÉXICO', 'Evaluación técnico-económica de la fabricación y distribución de cerveza artesanal en la región centro de México. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la fabricación y distribución de cerveza artesanal en la región centro de méxico', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '6965e17bc38ec_E6A_FINAL_FABRICACION Y DISTRIBUCION DE CERVEZA ARTESANAL EN LA REGION CENTRO DE MEXICO.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '6965e17bc38ec_E6A_FINAL_FABRICACION Y DISTRIBUCION DE CERVEZA ARTESANAL EN LA REGION CENTRO DE MEXICO.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA INTRODUCCIÓN AL MERCADO DE ALIMENTO NATURAL PARA PERROS EN LA CIUDAD DE MÉXICO', 'Evaluación técnico-económica para introducir al mercado de la Ciudad de México un alimento natural para perros. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, perros en la ciudad de méxico', 'DES/ESIQIE/S/005-19/2022-2025', '2025-06-01', '696b3d8963758_E-9 Alimento para perros.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '696b3d8963758_E-9 Alimento para perros.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA PRODUCCIÓN DE CHAMPÚ EN BARRA CON CÁSCARA DE RAMBUTÁN Y MANGO EN MÉXICO COMO DESARROLLO SOSTENIBLE', 'Evaluación técnico-económica de la producción de champú en barra con cáscara de rambután y mango, bajo un enfoque de desarrollo sostenible. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la producción de champú en barra con cáscara de rambután y mango en méxico como desarrollo sostenible', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '696b5a0317da8_E1-Champu en barra.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '696b5a0317da8_E1-Champu en barra.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA EXTRACCIÓN DE CELULOSA PARA LA FABRICACIÓN DE PAPEL A BASE DE HOJARASCA', 'Evaluación técnico-económica de la extracción de celulosa para fabricar papel a partir de hojarasca. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la fabricación de papel a base de hojarasca', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '697db83923f30_E4_TESINA_PAPEL A BASE DE HOJARASCA.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697db83923f30_E4_TESINA_PAPEL A BASE DE HOJARASCA.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA FABRICACIÓN DE PELLETS DE MADERA A PARTIR DE RESIDUOS DE LA INDUSTRIA MADERERA EN MÉXICO', 'Evaluación técnico-económica de la fabricación de pellets de madera utilizando residuos de la industria maderera en México. Tesina presentada en marzo de 2025.', 'trabajo terminal, tesina, ESIQIE, la fabricación de pellets de madera a partir de residuos de la industria maderera en méxico', 'DES/ESIQIE/S/005-20/2022-2025', '2025-03-01', '697db8b9bbcfe_E3-Pellets de madera.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697db8b9bbcfe_E3-Pellets de madera.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA EL DESARROLLO DE UN SISTEMA DE CAPTACIÓN DE AGUA PLUVIAL, PARA USO DOMÉSTICO', 'Evaluación técnico-económica para desarrollar un sistema doméstico de captación de agua pluvial. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, uso doméstico', 'DES/ESIQIE/S/005-20/2022-2025', '2025-06-01', '697db9c3d9ed4_E2-Sistema de Captación de Agua final.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697db9c3d9ed4_E2-Sistema de Captación de Agua final.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA ELABORACIÓN DE XOCONOSTLE DESHIDRATADO', 'Evaluación técnico-económica para la elaboración de xoconostle deshidratado. Tesina presentada el 28 de junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la elaboración de xoconostle deshidratado', 'DES/ESIQIE/S/005-21/2022-2025', '2025-06-28', '697dbb3b2f38a_Xoconostle deshidratado-Equipo 8 28-06-2025.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697dbb3b2f38a_Xoconostle deshidratado-Equipo 8 28-06-2025.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICA-ECONÓMICA PARA LA PRODUCCIÓN DE DRONES COMERCIALES DE REPARTO Y LOGÍSTICA', 'Evaluación técnica-económica para producir drones comerciales destinados al reparto y la logística. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la producción de drones comerciales de reparto y logística', 'DES/ESIQIE/S/005-19/2022-2025', '2025-06-01', '697dbd005cc32_E13-Dron de reparto de mercancias.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697dbd005cc32_E13-Dron de reparto de mercancias.pdf');

INSERT INTO trabajos (titulo, resumen, palabras_clave, numero_registro, fecha_titulacion, archivo_pdf, area_id)
SELECT 'EVALUACIÓN TÉCNICO-ECONÓMICA PARA LA PRODUCCIÓN DE TARIMAS A BASE DE PLÁSTICO RECICLADO BAJO EL ENFOQUE DE LA PLANEACIÓN ESTRATÉGICA', 'Evaluación técnico-económica de la producción de tarimas a base de plástico reciclado bajo un enfoque de planeación estratégica. Tesina presentada en junio de 2025.', 'trabajo terminal, tesina, ESIQIE, la producción de tarimas a base de plástico reciclado bajo el enfoque de la planeación estratégica', 'DES/ESIQIE/S/005-21/2022-2025', '2025-06-01', '697dbe92647f6_E21-Tarimas a Base de Plastico Reciclado.pdf', NULL
WHERE NOT EXISTS (SELECT 1 FROM trabajos WHERE archivo_pdf = '697dbe92647f6_E21-Tarimas a Base de Plastico Reciclado.pdf');

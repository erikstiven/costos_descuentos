-- Fecha: 2026-06-26
-- Base origen: supermagprueba
-- Cambio propuesto: kardex usa costo neto en compras con descuento.
-- NO ejecutar en produccion sin validar en pruebas.

CREATE OR REPLACE FUNCTION public.sp_kardex_inv_web(an_cod_empr integer, an_cod_sucu integer, an_cod_bode integer, an_cod_linp integer, an_cod_grpr integer, an_cod_cate integer, an_cod_marc integer, ada_feci date, ada_fecf date, as_cod_prod character varying, as_cod_pro2 character varying, as_cos_prod character varying)
 RETURNS character varying
 LANGUAGE plpgsql
AS $function$ 
		
DECLARE
msn2 varchar(10);
ln_linp_i INTEGER;
ln_linp_f INTEGER;
ln_grpr_i INTEGER;
ln_grpr_f INTEGER;
ln_cate_i INTEGER;
ln_cate_f INTEGER;
ln_marc_i INTEGER;
ln_marc_f INTEGER;
cpro CHAR ( 35 );
fecha DATE;
lda_fecf DATE;
fac_prov CHAR ( 20 );
tipo CHAR ( 1 );
dtra VARCHAR ( 10 );
cant DECIMAL ( 18, 6 );
A1 DECIMAL ( 18, 6 );
costo DECIMAL ( 18, 6 );
costoprovee_r CHAR ( 255 );
comentario1 CHAR ( 255 );
minv_num_comp_r INTEGER;
BEGIN
	IF length(as_cod_prod) = 0 THEN
		SELECT MIN
			( prod_cod_prod ) 
		into as_cod_prod
		FROM
			saeprod 
		WHERE
			prod_cod_empr = an_cod_empr 
			AND prod_cod_sucu = an_cod_sucu 
			AND TRIM ( prod_cod_prod ) <> '';
		
	END IF;
	IF length(as_cod_pro2) = 0 THEN
		SELECT MAX
			( prod_cod_prod ) 
		into as_cod_pro2
		FROM
			saeprod 
		WHERE
			prod_cod_empr = an_cod_empr 
			AND prod_cod_sucu = an_cod_sucu;
		
	END IF;
-- linea
	IF
		an_cod_linp <> 0 THEN
			ln_linp_i := an_cod_linp;
		ln_linp_f := an_cod_linp;
		ELSE SELECT MIN
			( linp_cod_linp ),
			MAX ( linp_cod_linp ) INTO ln_linp_i,
			ln_linp_f 
		FROM
			saelinp 
		WHERE
			linp_cod_empr = an_cod_empr;
		
	END IF;
-- grupo
	IF
		an_cod_grpr <> 0 THEN
			ln_grpr_i := an_cod_grpr;
		ln_grpr_f := an_cod_grpr;
		ELSE SELECT MIN
			( grpr_cod_grpr ),
			MAX ( grpr_cod_grpr ) INTO ln_grpr_i,
			ln_grpr_f 
		FROM
			saegrpr 
		WHERE
			grpr_cod_empr = an_cod_empr;
		
	END IF;
-- categoria
	IF
		an_cod_cate <> 0 THEN
			ln_cate_i := an_cod_cate;
		ln_cate_f := an_cod_cate;
		ELSE -- SQLINES LICENSE FOR EVALUATION USE ONLY
		SELECT MIN
			( cate_cod_cate ),
			MAX ( cate_cod_cate ) INTO ln_cate_i,
			ln_cate_f 
		FROM
			saecate 
		WHERE
			cate_cod_empr = an_cod_empr;
		
	END IF;
-- marca
	IF
		an_cod_marc <> 0 THEN
			ln_marc_i := an_cod_marc;
		ln_marc_f := an_cod_marc;
		ELSE SELECT MIN
			( marc_cod_marc ),
			MAX ( marc_cod_marc ) INTO ln_marc_i,
			ln_marc_f 
		FROM
			saemarc 
		WHERE
			marc_cod_empr = an_cod_empr;
		
	END IF;
	lda_fecf := ada_feci - 1;
--SALDO ANTERIOR
	CREATE TEMP TABLE
	IF
		NOT EXISTS t_sal_ante AS SELECT
		saeprbo.prbo_cod_prod,
		COALESCE (
			(
			SELECT SUM
				(
				CASE
						d.defi_tip_defi 
						WHEN '5' THEN
						C.dmov_can_dmov 
						WHEN '0' THEN
						C.dmov_can_dmov 
						WHEN '1' THEN
						- C.dmov_can_dmov 
						WHEN '6' THEN
						- C.dmov_can_dmov 
					END 
					) 
				FROM
					saedmov C,
					saeminv b,
					saedefi d 
				WHERE
					b.minv_cod_empr = C.dmov_cod_empr 
					AND b.minv_cod_sucu = C.dmov_cod_sucu 
					AND b.minv_num_comp = C.dmov_num_comp 
					AND C.dmov_cod_prod = saeprbo.prbo_cod_prod 
					AND d.defi_cod_empr = b.minv_cod_empr 
					AND d.defi_cod_tran = b.minv_cod_tran 
					AND b.minv_cod_empr = an_cod_empr 
					AND ( C.dmov_cod_bode = an_cod_bode ) 
					AND b.minv_fmov < ada_feci 
				),
				0 
				) + COALESCE (
				(
				SELECT SUM
					(
					CASE
							d.defi_tip_defi 
							WHEN '5' THEN
							C.dmov_can_dmov 
							WHEN '0' THEN
							C.dmov_can_dmov 
							WHEN '1' THEN
							- C.dmov_can_dmov 
							WHEN '6' THEN
							C.dmov_can_dmov 
						END 
						) 
					FROM
						saedmov C,
						saeminv b,
						saedefi d 
					WHERE
						b.minv_cod_empr = C.dmov_cod_empr 
						AND b.minv_cod_sucu = C.dmov_cod_sucu 
						AND b.minv_num_comp = C.dmov_num_comp 
						AND C.dmov_cod_prod = saeprbo.prbo_cod_prod 
						AND d.defi_cod_empr = b.minv_cod_empr 
						AND d.defi_cod_tran = b.minv_cod_tran 
						AND b.minv_cod_empr = an_cod_empr 
						AND C.dmov_bod_envi = an_cod_bode 
						AND b.minv_fmov < ada_feci 
					),
					0 
				) disp,
				COALESCE ((SELECT SUM(CASE
						d.defi_tip_defi 
						WHEN '5' THEN
						CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
						WHEN '0' THEN
						CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
						WHEN '1' THEN
						- CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
						WHEN '6' THEN
						- CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
					END) FROM saedmov C,saeminv b, saedefi d 
				WHERE b.minv_cod_empr = C.dmov_cod_empr 
					AND b.minv_cod_sucu = C.dmov_cod_sucu 
					AND b.minv_num_comp = C.dmov_num_comp 
					AND C.dmov_cod_prod = saeprbo.prbo_cod_prod
					AND d.defi_cod_empr = b.minv_cod_empr 
					AND d.defi_cod_tran = b.minv_cod_tran 
					AND b.minv_cod_empr = an_cod_empr 
					AND C.dmov_cod_bode = an_cod_bode 
					AND b.minv_fmov < ada_feci ), 0) + COALESCE ((SELECT SUM(CASE
							d.defi_tip_defi 
							WHEN '5' THEN
							CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
							WHEN '0' THEN
							CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
							WHEN '1' THEN
							- CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
							WHEN '6' THEN
							CASE WHEN C.dmov_can_dmov <> 0 AND C.dmov_cto_dmov > 0 THEN C.dmov_cto_dmov ELSE C.dmov_pun_dmov * C.dmov_can_dmov END
						END) FROM saedmov C,	saeminv b, saedefi d 
					WHERE b.minv_cod_empr = C.dmov_cod_empr 
						AND b.minv_cod_sucu = C.dmov_cod_sucu 
						AND b.minv_num_comp = C.dmov_num_comp 
						AND C.dmov_cod_prod = saeprbo.prbo_cod_prod 
						AND d.defi_cod_empr = b.minv_cod_empr 
						AND d.defi_cod_tran = b.minv_cod_tran 
						AND b.minv_cod_empr = an_cod_empr
						AND C.dmov_bod_envi = an_cod_bode 
						AND b.minv_fmov < ada_feci ),0) costo 
			FROM
				saeprbo,
				saeprod A 
			WHERE
				A.prod_cod_prod = saeprbo.prbo_cod_prod 
				AND A.prod_cod_empr = saeprbo.prbo_cod_empr 
				AND A.prod_cod_sucu = saeprbo.prbo_cod_sucu 
				AND saeprbo.prbo_cod_empr = an_cod_empr 
				AND saeprbo.prbo_cod_sucu = an_cod_sucu 
				AND A.prod_cod_linp BETWEEN ln_linp_i AND ln_linp_f 
				AND A.prod_cod_grpr BETWEEN ln_grpr_i AND ln_grpr_f 
				AND A.prod_cod_cate BETWEEN ln_cate_i AND ln_cate_f 
				AND A.prod_cod_marc BETWEEN ln_marc_i AND ln_marc_f 
				AND prbo_cod_bode = an_cod_bode 
				AND A.prod_cod_tpro = '2' 
				AND prbo_cod_prod BETWEEN as_cod_prod 
				AND as_cod_pro2;
			SELECT COUNT
				( * ) INTO A1 
			FROM
				t_sal_ante;
			dtra := 'I00';
			fac_prov := '0000000';
			FOR cpro,
			cant,
			costo IN SELECT
			prbo_cod_prod,
			disp,
			t_sal_ante.costo 
			FROM
				t_sal_ante
				loop
			IF
				cant <> 0 THEN
					tipo := 0;
				ELSE tipo := 1;
				
			END IF;
			if cant > 0 then
				INSERT INTO tmp_kardex_web ( empr_cod_empr, sucu_cod_sucu, fecha_ini, fecha_fin, prod_cod_prod, minv_fmov, factura, tipo, tran_cod, cantidad, costo, clpv_nom, detalle )
				VALUES
					( an_cod_empr, an_cod_sucu, ada_feci, ada_fecf, cpro, ada_feci, '000000000', 'SALDO INI', 'SALDO INICIAL', cant, costo/cant, '', '' );
			else
				INSERT INTO tmp_kardex_web ( empr_cod_empr, sucu_cod_sucu, fecha_ini, fecha_fin, prod_cod_prod, minv_fmov, factura, tipo, tran_cod, cantidad, costo, clpv_nom, detalle )
				VALUES
					( an_cod_empr, an_cod_sucu, ada_feci, ada_fecf, cpro, ada_feci, '000000000', 'SALDO INI', 'SALDO INICIAL', cant, cant, '', '' );
			end if;
			
		END loop;

DROP TABLE t_sal_ante;
-- actual
CREATE TEMP TABLE
IF
	NOT EXISTS t_mov_inve AS SELECT
	prod_cod_prod,
	minv_fmov,
	COALESCE ( minv_fac_prov, minv_num_sec ) minv_fac_prov,
	minv_cm1_minv,
CASE
		defi_tip_defi 
		WHEN '0' THEN
		'0' 
		WHEN '1' THEN
		'1' 
		WHEN '5' THEN
		'0' 
		WHEN '6' THEN
		'1' 
	END defi_tip_defi,
	minv_cod_tran,
CASE
	defi_tip_defi 
	WHEN '0' THEN
	dmov_can_dmov 
	WHEN '1' THEN
	- dmov_can_dmov 
	WHEN '5' THEN
	dmov_can_dmov 
	WHEN '6' THEN
	- dmov_can_dmov 
	END dmov_can_dmov,
	CASE WHEN dmov_can_dmov <> 0 AND dmov_cto_dmov > 0 THEN dmov_cto_dmov / dmov_can_dmov ELSE dmov_pun_dmov END AS dmov_cun_dmov,
	minv_num_comp,
	dmov_cod_dmov,
	(
		COALESCE ( ( SELECT ccos_nom_ccos  FROM saeccos WHERE ccos_cod_ccos = saedmov.dmov_cod_ccos AND ccos_cod_empr = saedmov.dmov_cod_empr ), '' ) || COALESCE ( ( SELECT clpv_nom_clpv FROM saeclpv WHERE clpv_cod_empr = saedmov.dmov_cod_empr AND clpv_cod_clpv = saeminv.minv_cod_clpv ), '' ) 
	) costoprovee 
FROM
	saeprbo,
	saeprod,
	saedmov,
	saeminv,
	saetran,
	saedefi 
WHERE
	prbo_cod_prod = prod_cod_prod 
	AND prbo_cod_empr = prod_cod_empr 
	AND prbo_cod_sucu = prod_cod_sucu 
	AND prod_cod_prod = dmov_cod_prod 
	AND prod_cod_empr = dmov_cod_empr 
	AND dmov_num_comp = minv_num_comp 
	AND dmov_num_prdo = minv_num_prdo 
	AND dmov_cod_empr = minv_cod_empr 
	AND dmov_cod_ejer = minv_cod_ejer 
	AND minv_cod_tran = tran_cod_tran 
	AND minv_cod_empr = tran_cod_empr 
	AND minv_cod_modu = tran_cod_modu 
	AND tran_cod_tran = defi_cod_tran 
	AND tran_cod_empr = defi_cod_empr 
	AND tran_cod_modu = defi_cod_modu 
	AND prbo_cod_bode = an_cod_bode 
	AND prbo_cod_empr = an_cod_empr 
	AND prbo_cod_sucu = an_cod_sucu 
	AND prbo_cos_prod = as_cos_prod 
	AND dmov_can_dmov <> 0 
	AND prod_cod_prod BETWEEN as_cod_prod 	AND as_cod_pro2 
	AND prod_cod_linp BETWEEN ln_linp_i 	AND ln_linp_f 
	AND prod_cod_grpr BETWEEN ln_grpr_i 	AND ln_grpr_f 
	AND prod_cod_cate BETWEEN ln_cate_i 	AND ln_cate_f 
	AND prod_cod_marc BETWEEN ln_marc_i 	AND ln_marc_f 
	AND dmov_cod_bode = an_cod_bode 
	AND minv_fmov BETWEEN ada_feci 
	AND ada_fecf 
	AND prod_cod_tpro = '2' 
	AND minv_cod_empr = an_cod_empr 
	AND defi_tip_defi IN ( '0', '1', '5', '6' ) UNION
SELECT
	prod_cod_prod,
	minv_fmov,
	COALESCE ( minv_fac_prov, minv_num_sec ) minv_fac_prov,
	minv_cm1_minv,
CASE
		defi_tip_defi 
		WHEN '0' THEN
		'0' 
		WHEN '1' THEN
		'1' 
		WHEN '5' THEN
		'0' 
		WHEN '6' THEN
		'0' 
	END defi_tip_defi,
	minv_cod_tran,
CASE
	defi_tip_defi 
	WHEN '0' THEN
	dmov_can_dmov 
	WHEN '1' THEN
	- dmov_can_dmov 
	WHEN '5' THEN
	dmov_can_dmov 
	WHEN '6' THEN
	dmov_can_dmov 
	END dmov_can_dmov,
	CASE WHEN dmov_can_dmov <> 0 AND dmov_cto_dmov > 0 THEN dmov_cto_dmov / dmov_can_dmov ELSE dmov_pun_dmov END AS dmov_cun_dmov,
	minv_num_comp,
	dmov_cod_dmov,
	(
		COALESCE ( ( SELECT ccos_nom_ccos FROM saeccos WHERE ccos_cod_ccos = saedmov.dmov_cod_ccos AND ccos_cod_empr = saedmov.dmov_cod_empr ), '' ) || COALESCE ( ( SELECT clpv_nom_clpv FROM saeclpv WHERE clpv_cod_empr = saedmov.dmov_cod_empr AND clpv_cod_clpv = saeminv.minv_cod_clpv ), '' ) 
	) costoprovee 
FROM
	saeprbo,
	saeprod,
	saedmov,
	saeminv,
	saetran,
	saedefi 
WHERE
	prbo_cod_prod = prod_cod_prod 
	AND prbo_cod_empr = prod_cod_empr 
	AND prbo_cod_sucu = prod_cod_sucu 
	AND prod_cod_prod = dmov_cod_prod 
	AND prod_cod_empr = dmov_cod_empr 
	AND dmov_num_comp = minv_num_comp 
	AND dmov_num_prdo = minv_num_prdo 
	AND dmov_cod_empr = minv_cod_empr 
	AND dmov_cod_ejer = minv_cod_ejer 
	AND minv_cod_tran = tran_cod_tran 
	AND minv_cod_empr = tran_cod_empr 
	AND minv_cod_modu = tran_cod_modu 
	AND tran_cod_tran = defi_cod_tran 
	AND tran_cod_empr = defi_cod_empr 
	AND tran_cod_modu = defi_cod_modu 
	AND prbo_cod_bode = an_cod_bode 
	AND prbo_cod_empr = an_cod_empr 
	AND prbo_cod_sucu = an_cod_sucu 
	AND prbo_cos_prod = as_cos_prod 
	AND dmov_can_dmov <> 0 
	AND prod_cod_prod BETWEEN as_cod_prod 
	AND as_cod_pro2 
	AND prod_cod_linp BETWEEN ln_linp_i 
	AND ln_linp_f 
	AND prod_cod_grpr BETWEEN ln_grpr_i 
	AND ln_grpr_f 
	AND prod_cod_cate BETWEEN ln_cate_i 
	AND ln_cate_f 
	AND prod_cod_marc BETWEEN ln_marc_i 
	AND ln_marc_f 
	AND dmov_bod_envi = an_cod_bode 
	AND minv_fmov BETWEEN ada_feci 
	AND ada_fecf 
	AND minv_cod_empr = an_cod_empr 
	AND defi_tip_defi IN ( '0', '1', '5', '6' ) 
	AND prod_cod_tpro = '2' 
ORDER BY
	1,
	2,
	4,
	3;
	
	
FOR cpro,
fecha,
fac_prov,
tipo,
dtra,
cant,
costo,
minv_num_comp_r,
costoprovee_r,
comentario1 IN SELECT
prod_cod_prod,
minv_fmov,
minv_fac_prov,
defi_tip_defi,
minv_cod_tran,
dmov_can_dmov,
dmov_cun_dmov,
minv_num_comp,
costoprovee,
TRIM ( minv_cm1_minv ) 
FROM
	t_mov_inve 
ORDER BY
	1,
	2,
	4,
	3
	loop
IF
	cant <> 0 THEN
		INSERT INTO tmp_kardex_web (
			empr_cod_empr,
			sucu_cod_sucu,
			fecha_ini,
			fecha_fin,
			prod_cod_prod,
			minv_fmov,
			factura,
			tipo,
			tran_cod,
			cantidad,
			costo,
			minv_num_comp,
			clpv_nom,
			detalle 
		)
	VALUES
		(
			an_cod_empr,
			an_cod_sucu,
			ada_feci,
			ada_fecf,
			cpro,
			fecha,
			fac_prov,
			tipo,
			dtra,
			cant,
			costo,
			minv_num_comp_r,
			costoprovee_r,
			comentario1 
		);
	
END IF;
END loop;


DROP TABLE t_mov_inve;
msn2 := 'OK';
return msn2;

END;

$function$

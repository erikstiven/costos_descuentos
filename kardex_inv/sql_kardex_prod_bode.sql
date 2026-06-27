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
	dmov_pun_dmov,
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
	AND prbo_cod_bode = 10 
	AND prbo_cod_empr = 1 
	AND prbo_cod_sucu = 1 
	AND prbo_cos_prod =  '2' 
	AND dmov_can_dmov <> 0 
	AND prod_cod_prod BETWEEN  'FERT021' 
	AND  'FERT021' 
	AND dmov_cod_bode = 10 
	AND minv_fmov BETWEEN '2023-01-01' AND '2024-01-01' 
	AND prod_cod_tpro = '2' 
	AND minv_cod_empr = 1 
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
	dmov_pun_dmov,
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
	AND prbo_cod_bode = 10 
	AND prbo_cod_empr = 1 
	AND prbo_cod_sucu = 1 
	AND prbo_cos_prod =  '2' 
	AND dmov_can_dmov <> 0 
	AND prod_cod_prod BETWEEN  'FERT021' 
	AND  'FERT021' 
	AND dmov_bod_envi = 10 
	AND minv_fmov BETWEEN '2023-01-01' 
	AND '2024-01-01' 
	AND minv_cod_empr = 1 
	AND defi_tip_defi IN ( '0', '1', '5', '6' ) 
	AND prod_cod_tpro = '2' 
ORDER BY
	1,
	2,
	4,
	3;
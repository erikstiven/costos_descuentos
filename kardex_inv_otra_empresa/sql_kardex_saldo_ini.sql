SELECT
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
					AND b.minv_cod_empr = 1 
					AND ( C.dmov_cod_bode = 10 ) 
					AND b.minv_fmov < '2023-01-01' 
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
						AND b.minv_cod_empr = 1 
						AND C.dmov_bod_envi = 10 
						AND b.minv_fmov < '2023-01-01' 
					),
					0 
				) disp,
				(
				SELECT
					cost_val_unit 
				FROM
					saecost 
				WHERE
					cost_cod_bode = 10 
					AND cost_cod_prod = A.prod_cod_prod 
					AND cost_cod_empr = 1 
					AND cost_cod_sucu = 1 
					AND cost_cod_cost = (
					SELECT MAX
						( cost_cod_cost ) 
					FROM
						saecost 
					WHERE
						cost_cod_bode = 10 
						AND cost_cod_prod = A.prod_cod_prod 
						AND cost_fec_cost < '2023-01-01' 
						AND cost_cod_empr = 1 
						AND cost_cod_sucu = 1 
						AND cost_val_unit > 0 
					) 
				) costo 
			FROM
				saeprbo,
				saeprod A 
			WHERE
				A.prod_cod_prod = saeprbo.prbo_cod_prod 
				AND A.prod_cod_empr = saeprbo.prbo_cod_empr 
				AND A.prod_cod_sucu = saeprbo.prbo_cod_sucu 
				AND saeprbo.prbo_cod_empr = 1 
				AND saeprbo.prbo_cod_sucu = 1 
				AND prbo_cod_bode = 10 
				AND A.prod_cod_tpro = '2' 
				AND prbo_cod_prod BETWEEN 'FERT021' 
				AND 'FERT021';

--SP KARDEX WEB 12-dic-2020 --

--drop procedure "informix".sp_kardex_inv_web--

create procedure "informix".sp_kardex_inv_web(an_cod_empr integer, an_cod_sucu integer, an_cod_bode integer, an_cod_linp integer, an_cod_grpr integer, an_cod_cate integer, an_cod_marc integer, ada_feci date, 
ada_fecf date, as_cod_prod char(35), as_cod_pro2 char(35), as_cos_prod char(1) )
returning char(35) as cod_prod, date as fecha_mov, char(20) as secu, char(1) as tipo, varchar(10) as tran_cod, decimal(18,6) as cant, decimal(18,6) as costo, integer as minv_num_comp_r, char(255) as prove, char(255) as det;

define ln_linp_i, ln_linp_f integer;
define ln_grpr_i, ln_grpr_f integer;
define ln_cate_i, ln_cate_f integer;
define ln_marc_i, ln_marc_f integer;
define cpro char(35);
define fecha, lda_fecf date;
define fac_prov char(20);
define tipo char(1);
define dtra varchar(10);
define cant,A1, cost decimal(18,6);
define costoprovee_r, comentario1 char(255);
define minv_num_comp_r integer;

if as_cod_prod is null or as_cod_prod = '' then
	let as_cod_prod = (select min(prod_cod_prod) from saeprod where prod_cod_empr = an_cod_empr and prod_cod_sucu = an_cod_sucu and trim(prod_cod_prod) <> '');
end if;
if as_cod_pro2 is null or as_cod_pro2 = '' then
	let as_cod_pro2 = (select max(prod_cod_prod) from saeprod where prod_cod_empr = an_cod_empr and prod_cod_sucu = an_cod_sucu);
end if;
-- linea
if an_cod_linp <> 0 then
	let ln_linp_i, ln_linp_f = an_cod_linp, an_cod_linp;
else
	select min(linp_cod_linp), max(linp_cod_linp) into ln_linp_i, ln_linp_f
	from saelinp
	where linp_cod_empr = an_cod_empr;
end if;

-- grupo
if an_cod_grpr <> 0 then
	let ln_grpr_i, ln_grpr_f = an_cod_grpr, an_cod_grpr;
else
	select min(grpr_cod_grpr), max(grpr_cod_grpr) into ln_grpr_i, ln_grpr_f
	from saegrpr
	where grpr_cod_empr = an_cod_empr;
end if;

-- categoria
if an_cod_cate <> 0 then
	let ln_cate_i, ln_cate_f = an_cod_cate, an_cod_cate;
else
	select min(cate_cod_cate), max(cate_cod_cate) into ln_cate_i, ln_cate_f
	from saecate
	where cate_cod_empr = an_cod_empr;
end if;

-- marca

if an_cod_marc <> 0 then
	let ln_marc_i, ln_marc_f = an_cod_marc, an_cod_marc;
else
	select min(marc_cod_marc), max(marc_cod_marc) into ln_marc_i, ln_marc_f
	from saemarc
	where marc_cod_empr = an_cod_empr;
end if;

let lda_fecf = ada_feci - 1;

--SALDO ANTERIOR
 SELECT saeprbo.prbo_cod_prod, 
            nvl(( select sum(case d.defi_tip_defi when '5' then 
                        c.dmov_can_dmov when '0' then 
                        c.dmov_can_dmov when '1' then 
                      - c.dmov_can_dmov when '6' then 
                      - c.dmov_can_dmov end)
                from  saedmov c,saeminv b,saedefi d where 
                        b.minv_cod_empr  = c.dmov_cod_empr and 
                        b.minv_cod_sucu  = c.dmov_cod_sucu and            
						b.minv_num_comp  = c.dmov_num_comp and 
                        c.dmov_cod_prod  = saeprbo.prbo_cod_prod and
                        d.defi_cod_empr  = b.minv_cod_empr and
                        d.defi_cod_tran  = b.minv_cod_tran and                        
						b.minv_cod_empr  = an_cod_empr  and
                        (c.dmov_cod_bode = an_cod_bode ) and  
                        b.minv_fmov     < ada_feci ),0)  +
            nvl((  select sum(case d.defi_tip_defi when '5' then      
						c.dmov_can_dmov when '0' then 
                        c.dmov_can_dmov when '1' then 
                      - c.dmov_can_dmov when '6' then 
                        c.dmov_can_dmov end)
                        from  saedmov c,saeminv b,saedefi d where 
                        b.minv_cod_empr  = c.dmov_cod_empr and 
                        b.minv_cod_sucu  = c.dmov_cod_sucu and
                        b.minv_num_comp  = c.dmov_num_comp and 
                        c.dmov_cod_prod  = saeprbo.prbo_cod_prod and
                        d.defi_cod_empr  = b.minv_cod_empr and
                        d.defi_cod_tran  = b.minv_cod_tran and
                        b.minv_cod_empr  = an_cod_empr  and
                        c.dmov_bod_envi  =an_cod_bode   and
                        b.minv_fmov     < ada_feci ),0) disp,
            (   SELECT cost_val_unit FROM saecost WHERE  
                        cost_cod_bode =  an_cod_bode and 
                        cost_cod_prod =  a.prod_cod_prod AND
                        cost_cod_empr =  an_cod_empr and 
                        cost_cod_sucu =  an_cod_sucu and 
                        cost_cod_cost  = ( SELECT max(cost_cod_cost) FROM saecost  WHERE        
													cost_cod_bode  = an_cod_bode and                                                   
													cost_cod_prod  = a.prod_cod_prod and 
                                                    cost_fec_cost < ada_feci AND             
													cost_cod_empr  = an_cod_empr and              
													cost_cod_sucu  = an_cod_sucu and 
                                                    cost_val_unit  >  0 ) ) costo
                FROM saeprbo, saeprod a  WHERE 
                a.prod_cod_prod = saeprbo.prbo_cod_prod  and     
				a.prod_cod_empr = saeprbo.prbo_cod_empr  and  
                a.prod_cod_sucu = saeprbo.prbo_cod_sucu  and  
                saeprbo.prbo_cod_empr = an_cod_empr AND  
                saeprbo.prbo_cod_sucu = an_cod_sucu  AND 
                prbo_cod_bode         = an_cod_bode and
				a.prod_cod_tpro       = '2' and
                prbo_cod_prod  between as_cod_prod and as_cod_pro2
into temp t_sal_ante;
SELECT COUNT (*) INTO A1 FROM t_sal_ante;


--raise exception -746,0,'ZZZ ' ||A1|| ' PROD1' ||as_cod_prod||'PROD2 ' ||as_cod_pro2||' aA' ;
--raise exception -746,0,'FECI ' ||ada_feci|| ' SUCU ' ||an_cod_sucu||'EMPR ' ||an_cod_empr||' A' ;

foreach
select prbo_cod_prod,disp,costo
into cpro, cant, cost
from t_sal_ante
--raise exception -746,0,'Costo ' ||cost|| ' cantidad' ||cant||' aA' ;
if cant >0 then 
--	raise exception -746,0,'Costo ' ||cost|| ' cantidad' ||cant||' a0' ;
	let tipo=0;
else
--	raise exception -746,0,'Costo ' ||cost|| ' cantidad' ||cant||' a1' ;
	let tipo=1;
end if;
let dtra = 'I00';
let fac_prov ='0000000';
-- return cpro, ada_feci, fac_prov, tipo, dtra, cant, cost ,'', ''with resume;
insert into tmp_kardex_web( empr_cod_empr,	sucu_cod_sucu,	fecha_ini,	fecha_fin,	prod_cod_prod,  minv_fmov,	factura,	  tipo,	          tran_cod,  cantidad, costo, clpv_nom, detalle)
			        values(an_cod_empr,     an_cod_sucu,    ada_feci,   ada_fecf,   cpro,           ada_feci,   '000000000',  'SALDO INI',    'SALDO INICIAL',  cant,     cost,  '',       '' );
end foreach;
drop table t_sal_ante;


-- actual
select prod_cod_prod, 
	minv_fmov,
	nvl(minv_fac_prov,minv_num_sec) minv_fac_prov,
	minv_cm1_minv,
	case defi_tip_defi
		when '0' then '0'
		when '1' then '1'	when '5' then '0'
		when '6' then '1'
	end defi_tip_defi,
	minv_cod_tran,
case defi_tip_defi
	when '0' then dmov_can_dmov	when '1' then - dmov_can_dmov
	when '5' then  dmov_can_dmov
	when '6' then - dmov_can_dmov
end dmov_can_dmov,  dmov_pun_dmov, minv_num_comp, dmov_cod_dmov,
(nvl((select ccos_nom_ccos[1,20]
from saeccos
where ccos_cod_ccos=saedmov.dmov_cod_ccos 
and ccos_cod_empr=saedmov.dmov_cod_empr),'')
||
nvl((select clpv_nom_clpv[1,20]
		from saeclpv where 
		clpv_cod_empr = saedmov.dmov_cod_empr
		and clpv_cod_clpv = saeminv.minv_cod_clpv),''))costoprovee

from saeprbo, saeprod, saedmov, saeminv, saetran, saedefi
where prbo_cod_prod = prod_cod_prod
and prbo_cod_empr = prod_cod_empr
and prbo_cod_sucu = prod_cod_sucu
and prod_cod_prod = dmov_cod_prod
and prod_cod_empr = dmov_cod_empr
and dmov_num_comp = minv_num_comp
and dmov_num_prdo = minv_num_prdo
and dmov_cod_empr = minv_cod_empr
and dmov_cod_ejer = minv_cod_ejer
and minv_cod_tran = tran_cod_tran
and minv_cod_empr = tran_cod_empr
and minv_cod_modu = tran_cod_modu
and tran_cod_tran = defi_cod_tran
and tran_cod_empr = defi_cod_empr
and tran_cod_modu = defi_cod_modu
and prbo_cod_bode = an_cod_bode
and prbo_cod_empr = an_cod_empr
and prbo_cod_sucu = an_cod_sucu
and prbo_cos_prod = as_cos_prod
and dmov_can_dmov <> 0
and prod_cod_prod between as_cod_prod and as_cod_pro2
and prod_cod_linp between ln_linp_i and ln_linp_f
and prod_cod_grpr between ln_grpr_i and ln_grpr_f
and prod_cod_cate between ln_cate_i and ln_cate_f
and prod_cod_marc between ln_marc_i and ln_marc_f
and dmov_cod_bode = an_cod_bode
and minv_fmov between ada_feci and ada_fecf
and prod_cod_tpro   = '2'
and minv_cod_empr = an_cod_empr
and defi_tip_defi in ('0','1','5','6')

union
select prod_cod_prod, 
minv_fmov,
nvl(minv_fac_prov,minv_num_sec) minv_fac_prov,
minv_cm1_minv,
case defi_tip_defi
	when '0'then '0'
	when '1' then '1'
	when '5' then '0'
	when '6' then '0'
end defi_tip_defi,
minv_cod_tran,
case defi_tip_defi
	when '0' then dmov_can_dmov
	when '1' then - dmov_can_dmov
	when '5' then  dmov_can_dmov
	when '6' then dmov_can_dmov
end dmov_can_dmov,  dmov_pun_dmov, minv_num_comp, dmov_cod_dmov,
(nvl((select ccos_nom_ccos[1,20]
from saeccos
where ccos_cod_ccos=saedmov.dmov_cod_ccos 
and ccos_cod_empr=saedmov.dmov_cod_empr),'')
||
nvl((select clpv_nom_clpv[1,20]
from saeclpv where 
clpv_cod_empr = saedmov.dmov_cod_empr
and clpv_cod_clpv = saeminv.minv_cod_clpv),''))costoprovee
from saeprbo, saeprod, saedmov, saeminv, saetran, saedefi
where prbo_cod_prod= prod_cod_prod
and prbo_cod_empr = prod_cod_empr
and prbo_cod_sucu = prod_cod_sucu
and prod_cod_prod = dmov_cod_prod
and prod_cod_empr = dmov_cod_empr
and dmov_num_comp = minv_num_comp
and dmov_num_prdo = minv_num_prdo
and dmov_cod_empr = minv_cod_empr
and dmov_cod_ejer = minv_cod_ejer
and minv_cod_tran = tran_cod_tran
and minv_cod_empr = tran_cod_empr
and minv_cod_modu = tran_cod_modu
and tran_cod_tran = defi_cod_tran
and tran_cod_empr = defi_cod_empr
and tran_cod_modu = defi_cod_modu
and prbo_cod_bode =an_cod_bode
and prbo_cod_empr = an_cod_empr
and prbo_cod_sucu =an_cod_sucu
and prbo_cos_prod = as_cos_prod
and dmov_can_dmov <> 0
and prod_cod_prod between as_cod_prod and as_cod_pro2
and prod_cod_linp between ln_linp_i and ln_linp_f
and prod_cod_grpr between ln_grpr_i and ln_grpr_f
and prod_cod_cate between ln_cate_i and ln_cate_f
and prod_cod_marc between ln_marc_i and ln_marc_f
and dmov_bod_envi = an_cod_bode
and minv_fmov between ada_feci and ada_fecf
and minv_cod_empr = an_cod_empr
and defi_tip_defi in ('0','1','5','6')
and prod_cod_tpro = '2' 
--order by 1,4,3
order by 1,2,4,3
into temp t_mov_inve;



foreach
	select prod_cod_prod, minv_fmov, minv_fac_prov, defi_tip_defi, minv_cod_tran, dmov_can_dmov, dmov_pun_dmov, minv_num_comp, costoprovee, trim(minv_cm1_minv)
	into cpro, fecha, fac_prov, tipo, dtra, cant, cost, minv_num_comp_r, costoprovee_r, comentario1
	from t_mov_inve
	order by 1,2,4,3
	if cant <> 0  then
	--	return cpro, fecha, fac_prov, tipo, dtra, cant, cost,costoprovee_r, comentario1 with resume;
		insert into tmp_kardex_web( empr_cod_empr,	sucu_cod_sucu,	fecha_ini,	fecha_fin,	prod_cod_prod, minv_fmov,	factura,	tipo,	tran_cod, cantidad, costo, minv_num_comp, clpv_nom, detalle)
					         values(an_cod_empr,   an_cod_sucu,     ada_feci, ada_fecf,   cpro,           fecha,      fac_prov,   tipo,    dtra,    cant,     cost,  minv_num_comp_r, costoprovee_r, comentario1);
	end if;
end foreach;
return cpro, fecha, fac_prov, tipo, dtra, cant, cost, minv_num_comp_r, costoprovee_r, comentario1 with resume;
drop table t_mov_inve;
end procedure

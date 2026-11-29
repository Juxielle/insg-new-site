@php($hasBanner = !Route::is('home') && empty($isLandingPage))
<header class="{{ $hasBanner ? 'has_bandeau' : '' }} scrollable-section" data-section-title="Haut de page">
   <div class="header_cols clearfix"><!--
	   --><div class="header_col1">
	    	






<div class="banniere" role="banner">
	
		<a href="{{ route('home') }}" class="banniere__logo logo-principal" title="Institut National des Sciences de Gestion - Retour à la page d'accueil">
	        <span class="banniere__embleme">
                <img src="{{ asset('assets/images/insg-logo.png') }}" alt="Logo INSG Gabon" class="insg_logo_img" />
            </span>
            <span class="banniere__texte">
                <span class="banniere__sigle">INSG</span>
                <span class="banniere__nom">Institut National des<br>Sciences de Gestion</span>
                <span class="banniere__pays">Libreville &bull; Gabon</span>
            </span>
	    </a>
	    <img class="spacer_logo" src="{{ asset('assets/images/insg-logo.png') }}" alt="Logo INSG Gabon" title="Institut National des Sciences de Gestion - Retour à la page d'accueil"/>
	
</div>
	      </div><!--
	   --><div class="header_col2"><!--
	      --><div class="header_col2__ligne1 clearfix">
	    		<div class="col2__ligne1__left_side">
	    			
<ul id="acces_directs" aria-hidden="true"><!-- 
    




	       --><li class="acces-directs menu__level__item header_toogle">
			               	<button class="header_toogle__libelle" data-toggle="[data-toggle-id='acces-1']" data-toggle-group="menus" type="button"><span class="header_toogle__libelle-texte">Départements & Cycles</span></button>
			                <div class="menu__level header_toogle__menu" data-toggle-id="acces-1" data-toggle-target><!--
				                 
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<span class="item_level1">Départements & Cycles</span>
													<ul class="menu_level2_list">
														<li class="menu_level2_item">
															<a href="/departement-gestion-appliquee" class="type_rubrique_0004 item_level2">Département Gestion Appliquée (GA)</a>
														</li>
														<li class="menu_level2_item">
															<a href="/departement-marketing-affaires-internationales" class="type_rubrique_0004 item_level2">Département Marketing et Affaires Internationales (MAI)</a>
														</li>


														<li class="menu_level2_item">
															<a href="/cycle-master" class="type_rubrique_0004 item_level2">Cycle Master Professionnel et Recherche</a>
														</li>
														<li class="menu_level2_item">
															<a href="/cycle-bts" class="type_rubrique_0004 item_level2">Cycle BTS Professionnalisant</a>
														</li>
													</ul>
												</li>
											</ul><!--
											
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<span class="item_level1">Centres de recherche INSG</span>
													<ul class="menu_level2_list">
														<li class="menu_level2_item">
															<a href="/laboratoire-de-recherche-historique-rhone-alpes" class="type_rubrique_0004 item_level2"><strong>Finance et gouvernance</strong> — Performance financière, risques et gouvernance des organisations.</a>
														</li>
														<li class="menu_level2_item">
															<a href="/recherche-management-gouvernance" class="type_rubrique_0004 item_level2"><strong>Management et RH</strong> — Leadership, compétences et transformation des organisations.</a>
														</li>
														<li class="menu_level2_item">
															<a href="/recherche-information-communication" class="type_rubrique_0004 item_level2"><strong>Développement durable</strong> — Responsabilité sociale, territoires et transitions économiques.</a>
														</li>
													</ul>
												</li>
											</ul><!--
											
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<span class="item_level1">Pôles & Entités d'excellence</span>
													<ul class="menu_level2_list">
														<li class="menu_level2_item">
															<a href="/campus-de-bourg-en-bresse" class="type_rubrique_0004 item_level2">Incubateur des Métiers & Pôle Entrepreneuriat</a>
														</li>
														<li class="menu_level2_item">
															<a href="/pole-reussite-3" class="type_rubrique_0004 item_level2">Pôle Insertion & Réussite Étudiante</a>
														</li>
														<li class="menu_level2_item">
															<a href="/bibliotheques-universitaires-3" class="type_rubrique_0004 item_level2">Bibliothèque Universitaire & Documentation</a>
														</li>
													</ul>
												</li>
											</ul><!--
			                   
			              --></div>
		                
			               	<button class="header_toogle__libelle" data-toggle="[data-toggle-id='acces-2']" data-toggle-group="menus" type="button"><span class="header_toogle__libelle-texte">Filières de Gestion</span></button>
			                <div class="menu__level header_toogle__menu" data-toggle-id="acces-2" data-toggle-target><!--
				                 
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/finance-controle-audit-comptabilite" class="type_rubrique_0001 item_level1">Finance - Contrôle - Audit - Comptabilité</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/marketing-vente" class="type_rubrique_0001 item_level1">Marketing - Vente - Communication</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/management-ressources-humaines" class="type_rubrique_0001 item_level1">Management - Ressources humaines</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/numerique-systemes-d-information" class="type_rubrique_0001 item_level1">Numérique - Systèmes d'information</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/assurance-banque" class="type_rubrique_0001 item_level1">Assurance - Banque - Finance</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/achat-management-industriel-qualite" class="type_rubrique_0001 item_level1">Achat - Logistique - Qualité</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/entrepreneuriat-innovation" class="type_rubrique_0001 item_level1">Entrepreneuriat - Innovation</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/gestion" class="type_rubrique_0001 item_level1">Gestion &amp; Stratégie d'Entreprise</a>
												</li>
											</ul><!--
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													<a href="/international-interculturel-langues" class="type_rubrique_0001 item_level1">Commerce International &amp; Douanes</a>
												</li>
											</ul><!--
			                   
			              --></div>
		                
			               	<button class="header_toogle__libelle" data-toggle="[data-toggle-id='acces-3']" data-toggle-group="menus" type="button"><span class="header_toogle__libelle-texte">Ressources & Outils</span></button>
			                <div class="menu__level header_toogle__menu" data-toggle-id="acces-3" data-toggle-target><!--
				                 
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													
														<span class="item_level1">Ressources</span>
													
													
														<ul class="menu_level2_list">
															
																<li class="menu_level2_item">
																	
																		<a href="/bibliotheque-numerique" class="type_rubrique_0004 item_level2"  >Bibliothèque numérique</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/mediatheque" class="type_rubrique_0004 item_level2"  >Médiathèque</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/centre-de-competences-en-langues" class="type_rubrique_0001 item_level2"  >Centre de compétences en langues</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/plateforme-pedagogique" class="type_rubrique_0004 item_level2"  >Plateforme pédagogique</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/u3e-site-d-emploi-de-l-universite" class="type_rubrique_0004 item_level2"  >Espace Carrières & Emploi INSG</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/web-tv" class="type_rubrique_0004 item_level2"  >Web TV</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/youtube-Libreville-3" class="type_rubrique_0004 item_level2"  >Youtube INSG Gabon</a>
																	
																</li>
															
														</ul>
													
												</li>
											</ul><!--
											
				               	  		--><ul class="menu_level1_list">
												<li class="menu_level1_item">
													
														<span class="item_level1">Outils</span>
													
													
														<ul class="menu_level2_list">
															
																<li class="menu_level2_item">
																	
																		<a href="/intranet" class="type_rubrique_0004 item_level2"  >Intranet</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/mot-de-passe" class="type_rubrique_0001 item_level2"  >Mot de passe</a>
																	
																</li>
															
																<li class="menu_level2_item">
																	
																		<a href="/annuaire" class="type_rubrique_0004 item_level2"  >Annuaire</a>
																	
																</li>
															
														</ul>
													
												</li>
											</ul><!--
											
			                   
			              --></div>
		                
	          
	       </li><!--

 --></ul>
	    		</div>
	    		<div class="col2__ligne1__right_side clearfix"><!--
	    			







	    			






--><div id="versions" class="header_toogle">
		<button class="header_toogle__libelle" data-toggle="[data-toggle-id='menuversions']" data-toggle-group="menus" type="button"><span class="header_toogle__libelle-texte">fr</span></button>
		<div data-toggle-id="menuversions" class="header_toogle__menu" data-toggle-target>
			<ul><li class="versions__item versions_en"  lang="en"><a href="/accueil-en" hreflang="en">
		                        en
		                      </a></li>
			</ul> 
		</div>
	</div><!--
	
	    			



            --><div id="profil" class="menu__level__item header_toogle">
                    <button class="header_toogle__libelle" data-toggle="[data-toggle-id='profil-0']" data-toggle-group="menus" type="button"><span class="header_toogle__libelle-texte">Vous êtes</span></button>
                    <div class="menu__level header_toogle__menu" data-toggle-id="profil-0" data-toggle-target>
                       <ul>
                           
                            <li class="menu__level__item">
                                
                                    <a href="/lyceen" class="type_rubrique_0001">Lycéen</a>
                                 
                            </li>
                          
                            <li class="menu__level__item">
                                
                                    <a href="/nouvel-etudiant" class="type_rubrique_0001">Nouvel étudiant</a>
                                 
                            </li>
                          
                            <li class="menu__level__item">
                                
                                    <a href="/diplome" class="type_rubrique_0001">Diplômé</a>
                                 
                            </li>
                          
                            <li class="menu__level__item">
                                
                                    <a href="/vacataire-enseignant" class="type_rubrique_0001">Vacataire enseignant</a>
                                 
                            </li>
                          
                            <li class="menu__level__item">
                                
                                    <a href="/journaliste" class="type_rubrique_0001">Journaliste</a>
                                 
                            </li>
                          
                       </ul>
                    </div>
               
            </div><!--
	    			

--><div id="recherche-simple-mobile" class="header_toogle">
    <button class="header_toogle__libelle" data-toggle="[data-toggle-id='recherchesimple']" data-toggle-group="menus" type="button"><span class="icon icon-search header_toogle__libelle-texte"></span></button>
    <div data-toggle-id="recherchesimple" class="header_toogle__menu" data-toggle-target><!--
        













--><div id="recherche-simple">
    <form action="/search" method="get" itemprop="potentialAction" itemscope itemtype="http://schema.org/SearchAction" class="search-form search-form--default">
        <meta itemprop="target" content="/search?beanKey=150bfcee-1f87-11e7-a0e0-b753bedcad22&l=0&q="/>
        <input type="hidden" name="beanKey" value="150bfcee-1f87-11e7-a0e0-b753bedcad22" />
        
            <input type="hidden" name="site" value="INS-ACCUEIL" />
        
        <input type="hidden" name="l" value="0"/>
        <input type="hidden" name="RH" value="INS-ACCUEIL"/>
        <input itemprop="query-input" name="q" role="search" type="text" id="default-MOTS_CLEFS" value="" placeholder="Rechercher" title="Recherche par mots-clés" /><!--
        --><button type="submit" title="Rechercher" value=""><span class="recherche-simple__label">Rechercher</span></button>
    </form>
</div><!--

    --></div>
</div><!--
	    			













					--><a class="header_lien header_menu_intranet" href="/intranet-1" class="type_rubrique_0004" title="Intranet"></a><!--
				

	    	--></div>
	    	</div><!--
	     --><div class="header_col2__ligne2"><!--
		     --><div id="menu" role="navigation" aria-expanded="false">
			        <button class="menu__toggle" type="button" aria-label="Menu principal" aria-controls="menu_principal" aria-expanded="false">
			            <span class="icon- open-menu">menu</span>
			            <span class="icon- close-menu">close</span>
			        </button>
			        



















    








    
    
        
        
            <ul class="menu__level  menu__level--0"  id="menu_principal"><!--
        
        
        
    

    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0    menu__level__item--first-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-PRES']" data-toggle-group="menus">Institut</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PRES']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 has-accroche" data-toggle-id="INS-PRES" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('about') }}" aria-expanded="false">L'Institut National des Sciences de Gestion</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PRESuniv']" data-toggle-group="INS-PRES-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-PRESuniv" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/histoire" aria-expanded="false">Histoire</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/gouvernance" aria-expanded="false">Gouvernance</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1512554129336']" data-toggle-group="INS-PRES-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1512554129336" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/equipe-presidentielle" aria-expanded="false">Équipe présidentielle</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/conseils" aria-expanded="false">Conseils</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/textes-statutaires" aria-expanded="false">Textes statutaires</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/arretes" aria-expanded="false">Arrêtés</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/organisation" aria-expanded="false">Organisation</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/grands-projets" aria-expanded="false">Grands projets</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1737366327246']" data-toggle-group="INS-PRES-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1737366327246" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/tiers-lieu" aria-expanded="false">Tiers-lieu</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/amenagements-campus-bourg-en-bresse" aria-expanded="false">Infrastructures & Aménagements du Campus</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/handiversite" aria-expanded="false">Handiversité</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/fondation" aria-expanded="false">Fondation</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/chiffres-cles" aria-expanded="false">Chiffres clés</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('campus') }}" aria-expanded="false">Nos campus</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PRESloca']" data-toggle-group="INS-PRES-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-PRESloca" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/campus-de-la-manufacture-des-tabacs" aria-expanded="false">Campus Principal (Libreville)</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/campus-des-quais" aria-expanded="false">Pôle Masters & Recherche</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/campus-de-bourg-en-bresse-2" aria-expanded="false">Incubateur & Pôle Entrepreneuriat</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/carrieres-et-emploi" aria-expanded="false">Carrières et emploi</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/organiser-un-evenement-1" aria-expanded="false">Organiser un événement</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('actualites.index') }}" aria-expanded="false">Actualités</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-ACTU']" data-toggle-group="INS-PRES-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-ACTU" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('actualites.index') }}" aria-expanded="false">Toute l'actu</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0500" href="{{ route('evenements.index') }}" aria-expanded="false">Calendrier</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
                --><div class="menu__level__accroche">
                                    <img alt="Projet d'établissement 2021-2026" src="{{ asset('assets/images/insg-image-2.jpeg') }}">    <br>
<a class="lien_interne" href="/projet-detablissement-2021-2026">Projet d'établissement 2021-2026</a>

                </div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0    menu__level__item--first-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='1305190882406']" data-toggle-group="menus">Formation</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1305190882406']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 has-accroche" data-toggle-id="1305190882406" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('formations.index') }}" aria-expanded="false">Nos formations</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('admissions') }}" aria-expanded="false">Candidater et s'inscrire</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1353663496087']" data-toggle-group="1305190882406-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1353663496087" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('concours.index') }}">Concours d’entrée</a><!--
        --></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><!--
                --><a class="libelle link type_rubrique_0001" href="{{ route('concours.annonces') }}">Annonces officielles</a><!--
        --></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><!--
                --><a class="libelle link type_rubrique_0001" href="{{ route('concours.resultats') }}">Résultats des concours</a><!--
        --></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><!--
                --><a class="libelle link type_rubrique_0001" href="/etudiant-etranger" aria-expanded="false">Étudiant étranger</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/etudiant-francais" aria-expanded="false">Étudiant français</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/orientation-insertion-professionnelle" aria-expanded="false">Orientation & Insertion professionnelle</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-VIEEinfo']" data-toggle-group="1305190882406-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-VIEEinfo" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/information-orientation" aria-expanded="false">Information - Orientation</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/insertion-professionnelle" aria-expanded="false">Insertion professionnelle</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/devenir-des-diplomes" aria-expanded="false">Devenir des diplômés</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0500" href="/calendrier-orientation-et-insertion-professionnelle" aria-expanded="false">Calendrier orientation et insertion professionnelle</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/reussir-ses-etudes" aria-expanded="false">Réussir ses études</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1403770030708']" data-toggle-group="1305190882406-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1403770030708" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/pole-reussite" aria-expanded="false">Pôle Réussite</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/formation-continue" aria-expanded="false">Formation continue</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-FORMfac']" data-toggle-group="1305190882406-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-FORMfac" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/validation-des-acquis" aria-expanded="false">Validation des acquis</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/alternance" aria-expanded="false">Alternance</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/entrepreneuriat-etudiant" aria-expanded="false">Entrepreneuriat étudiant</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/preparation-aux-concours" aria-expanded="false">Préparation aux concours</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
                --><div class="menu__level__accroche">
                    <h5>Nourrissez votre curiosité avec l'Institut Culture &amp; Savoirs</h5>
<a class="lien_interne" href="/universite-culture-savoirs" style="text-decoration: none; border: none;" title="Institut Culture &amp; Savoirs">                <img src="{{ asset('assets/images/cs.jpeg') }}" alt="Institut Culture &amp; Savoirs" style="width: 240px; height: 126px; margin: 0px; float: none;">    </a><br>
<br>
Ouverte à tout public sans condition d'âge ni de diplôme

                </div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0    menu__level__item--first-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-RECH']" data-toggle-group="menus">Recherche</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-RECH']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 has-accroche" data-toggle-id="INS-RECH" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/panorama-recherche" aria-expanded="false">Panorama de la recherche</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-RECHpres']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-RECHpres" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/accompagnement-du-service-de-la-recherche" aria-expanded="false">Accompagnement du service de la Recherche</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/focus-iuf" aria-expanded="false">Équipe de recherche de l’INSG</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/politique-de-recherche" aria-expanded="false">Politique de recherche</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1712151199253']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1712151199253" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/science-ouverte-3" aria-expanded="false">Science ouverte</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/label-hr-excellence-in-research" aria-expanded="false">Label HR Excellence in Research</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/integrite-scientifique-1" aria-expanded="false">Intégrité scientifique</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/unites-de-recherche" aria-expanded="false">Unités de recherche</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/etudes-doctorales-et-hdr" aria-expanded="false">Études doctorales & HDR</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1449756846292']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1449756846292" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/etudes-doctorales-3" aria-expanded="false">Études doctorales</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/hdr" aria-expanded="false">HDR</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/programmes-productions-scientifiques" aria-expanded="false">Programmes et productions scientifiques</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1340612752614']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1340612752614" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/parutions" aria-expanded="false">Parutions</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/theses" aria-expanded="false">Thèses</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/portail-hal-1" aria-expanded="false">Portail HAL</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/programmes-recherche" aria-expanded="false">Programmes de recherche</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/appuis-a-la-recherche" aria-expanded="false">Appuis à la recherche</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1707811798776']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1707811798776" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/reseau-cador" aria-expanded="false">Réseau CADOR</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/international" aria-expanded="false">International</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/la-recherche-dans-la-cite" aria-expanded="false">La recherche dans la cité</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1711790742778']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1711790742778" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/mediation-scientifique" aria-expanded="false">Médiation scientifique</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/expertises" aria-expanded="false">Expertises</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/actualites-recherche" aria-expanded="false">Actualités</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1400245766423']" data-toggle-group="INS-RECH-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1400245766423" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/manifestations-scientifiques" aria-expanded="false">Manifestations scientifiques</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/soutenances" aria-expanded="false">Soutenances</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/prix-et-distinctions" aria-expanded="false">Prix et distinctions</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/projections-debats-1" aria-expanded="false">Projections-débats</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/nos-chercheurs-dans-les-medias" aria-expanded="false">Nos chercheurs dans les médias</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
                --><div class="menu__level__accroche">
                    <h5>Nos engagements</h5>

<div><a class="lien_interne" href="/label-hr-excellence-in-research" title="Label HR Excellence in Research">                <img src="{{ asset('assets/images/logos/logo-hrs4r_1727269160341-png') }}" alt="Label HR Excellence in Research" style="margin: 4px 0px; float: right; height: 54px;">    </a><br>
<a class="lien_interne" href="/label-hr-excellence-in-research" title="Label HR Excellence in Research">HRER</a></div>

<div style="clear: both;"><a class="lien_interne" href="/science-ouverte-3" title="Science ouverte">                <img src="{{ asset('assets/images/logos/science-ouverte_1727269265966-png') }}" alt="Science ouverte" style="margin: 4px 0px; float: right; height: 54px;">    </a><br>
<a class="lien_interne" href="/science-ouverte-3">Science ouverte</a></div>

<div style="clear: both;"><a class="lien_interne" href="/integrite-scientifique-1" title="Intégrité scientifique">                <img src="{{ asset('assets/images/logos/integrite-scientifique2_1727269421853-png') }}" alt="Intégrité scientifique" style="margin: 4px 0px; float: right; height: 54px;">    </a><br>
<a class="lien_interne" href="/integrite-scientifique-1">Intégrité scientifique</a></div>

<div style="clear: both;"><a class="lien_interne" href="/transition-ecologique-et-humanites-environnementales" title="Développement Durable et Responsabilité Sociétale">                <img src="{{ asset('assets/images/logos/logo-dd-rs-290_1727269385243-png') }}" alt="Développement Durable et Responsabilité Sociétale" style="margin: 4px 0px; float: right; height: 54px;">    </a><br>
<a class="lien_interne" href="/transition-ecologique-et-humanites-environnementales" title="Développement Durable et Responsabilité Sociétale">DD-RS</a></div>

<div style="clear: both;"><br>
<a class="lien_interne" href="/culture-libre" title="Culture libre">Culture Libre</a></div>

                </div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        -->@include('partials.incubator-menu')
        <li class="menu__level__item item__level--0    menu__level__item--first-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-RELA']" data-toggle-group="menus">Entreprises</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-RELA']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 " data-toggle-id="INS-RELA" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/former-ses-collaborateurs" aria-expanded="false">Former ses collaborateurs</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/recruter-ses-collaborateurs" aria-expanded="false">Recruter ses collaborateurs</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/verser-la-taxe-dapprentissage" aria-expanded="false">Verser la taxe d'apprentissage</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/marches-publics" aria-expanded="false">Marchés Publics</a><!--
        --></li><!--
        --><li class="menu__level__item item__level--1 menu__level__item--last-column"><!--
                --><a class="libelle link type_rubrique_0001" href="{{ route('partenaires') }}" @if(Route::is('partenaires')) aria-current="page" @endif>Partenaires</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0    menu__level__item--last-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-INTE']" data-toggle-group="menus">International</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-INTE']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 has-accroche" data-toggle-id="INS-INTE" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/politique-internationale" aria-expanded="false">Politique Internationale </a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/cooperation-internationale" aria-expanded="false">Coopération Internationale </a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1513089306174']" data-toggle-group="INS-INTE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1513089306174" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/alliance-aime" aria-expanded="false">Alliance AIME</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/venir-a-Libreville-3" aria-expanded="false">Rejoindre l'INSG Gabon </a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1513099714741']" data-toggle-group="INS-INTE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1513099714741" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="#" aria-expanded="false">Student Exchange | Étudiant en échange</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/fee-paying-etudiant-individuel" aria-expanded="false">Fee Paying | Étudiant individuel</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="#" aria-expanded="false">Foire aux questions</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/etudier-a-Libreville-3" aria-expanded="false">Étudier à l'INSG Gabon</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/partir-a-l-etranger" aria-expanded="false">Partir à l'étranger</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1513100013960']" data-toggle-group="INS-INTE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1513100013960" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/les-programmes-courts" aria-expanded="false">Les programmes courts</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/etudes-1" aria-expanded="false">Études</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/financer-votre-depart" aria-expanded="false">Financer votre départ </a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/tester-votre-niveau-de-langue-1" aria-expanded="false">Tester votre niveau de langue</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/foire-aux-questions-mobilite-sortante" aria-expanded="false">Foire aux questions</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('actualites.index') }}" aria-expanded="false">Actualités</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
                --><div class="menu__level__accroche">
                                    <img src="{{ asset('assets/images/logo-aime.jpeg') }}" alt="Alliance Internationale des Instituts Méditerranéennes - AIME" style="margin: 4px 5px; float: none;">    <br>
<a class="lien_interne" href="/alliance-aime">AIME - Alliance Internationale des instituts MEditerranéennes</a>

                </div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0    menu__level__item--last-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-VIEE']" data-toggle-group="menus">Campus</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-VIEE']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 has-accroche" data-toggle-id="INS-VIEE" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('vie-associative') }}" aria-expanded="false">Vie associative</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-VIEEvivre-asso']" data-toggle-group="INS-VIEE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-VIEEvivre-asso" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('vie-associative') }}" aria-expanded="false">Associations INSG Gabon</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_" href="#" aria-expanded="false">Autres associations</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/culture-1" aria-expanded="false">Culture</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-VIEEvivre-cult']" data-toggle-group="INS-VIEE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-VIEEvivre-cult" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('evenements.index') }}" aria-expanded="false">Agenda</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/ateliers" aria-expanded="false">Ateliers</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('actualites.index') }}" aria-expanded="false">Toute l'actu</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/residences-d-artistes" aria-expanded="false">Résidences d'artistes</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/sport-1" aria-expanded="false">Sport</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-VIEEvivre-sport']" data-toggle-group="INS-VIEE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-VIEEvivre-sport" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('evenements.index') }}" aria-expanded="false">Agenda</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/talents" aria-expanded="false">Talents</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('vie-associative') }}" aria-expanded="false">Engagement étudiant</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/sante-social-handicap" aria-expanded="false">Santé / Social / Handicap</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1513001965818']" data-toggle-group="INS-VIEE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1513001965818" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/sante-1" aria-expanded="false">Santé</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/pole-handicap-etudiant" aria-expanded="false">Pôle Handicap Étudiant</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/aides-financieres" aria-expanded="false">Aides financières</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/episcia-lepicerie-sociale-et-solidaire-3" aria-expanded="false">Episcia</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/vie-pratique" aria-expanded="false">Vie pratique</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1513287803819']" data-toggle-group="INS-VIEE-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1513287803819" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/logement" aria-expanded="false">Logement</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/restauration" aria-expanded="false">Restauration</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/transports" aria-expanded="false">Transports</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
                --><div class="menu__level__accroche">
                                    <img src="{{ asset('assets/images/logo-podcast.jpeg') }}" alt="Commun Campus - Institut National des Sciences de Gestion" style="margin: 0px; float: none;">    <br>
<a class="lien_interne" href="/commun-campus">Commun Campus,<br>
le podcast de l'Institut</a>

                </div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0 menu__level__item--acces-directs   menu__level__item--last-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='1507109849370']" data-toggle-group="menus">Accès directs</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1507109849370']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 " data-toggle-id="1507109849370" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/ufr-instituts" aria-expanded="false">Départements & Cycles</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1507110067981']" data-toggle-group="1507109849370-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1507110067981" >
                <div>
                    <ul><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/departement-gestion-appliquee">Département Gestion Appliquée (GA)</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/departement-marketing-affaires-internationales">Département Marketing et Affaires Internationales (MAI)</a></li><!--
        --><!--
        --><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/cycle-master">Cycle Master Professionnel et Recherche</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/cycle-bts">Cycle BTS Professionnalisant</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/laboratoire-de-recherche-historique-rhone-alpes"><strong>CERME</strong> - Management & Économie</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/recherche-management-gouvernance"><strong>CRDG</strong> - Droit & Gouvernance</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/recherche-information-communication"><strong>CERGIC</strong> - Gestion de l'Information</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/campus-de-bourg-en-bresse">Incubateur des Métiers & Entrepreneuriat</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0004" href="/pole-reussite-3">Pôle Insertion & Réussite Étudiante</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--last-column"><a class="libelle link type_rubrique_0004" href="/bibliotheques-universitaires-3">Bibliothèque Universitaire & Documentation</a></li><!--
    --></ul>
            </div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/champs-disciplinaires" aria-expanded="false">Filières de Gestion</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1507110105419']" data-toggle-group="1507109849370-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1507110105419" >
                <div>
                    <ul><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/finance-controle-audit-comptabilite">Finance - Contrôle - Audit - Comptabilité</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/marketing-vente">Marketing - Vente - Communication</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/management-ressources-humaines">Management - Ressources humaines</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/numerique-systemes-d-information">Numérique - Systèmes d'information</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/assurance-banque">Assurance - Banque - Finance</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/achat-management-industriel-qualite">Achat - Logistique - Qualité</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/entrepreneuriat-innovation">Entrepreneuriat - Innovation</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--first-column"><a class="libelle link type_rubrique_0001" href="/gestion">Gestion &amp; Stratégie d'Entreprise</a></li><!--
        --><li class="menu__level__item item__level--2 menu__level__item--last-column"><a class="libelle link type_rubrique_0001" href="/international-interculturel-langues">Commerce International &amp; Douanes</a></li><!--
    --></ul>
            </div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/ressources-et-outils" aria-expanded="false">Ressources & Outils</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='1507110133459']" data-toggle-group="1507109849370-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="1507110133459" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_" href="#" aria-expanded="false">Ressources</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_" href="#" aria-expanded="false">Outils</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        
            
        

        --><li class="menu__level__item item__level--0  menu__level__item--profil  menu__level__item--last-column"><!--

        
            
             
            
            
                --><button class="libelle" type="button" data-toggle="[data-toggle-id='INS-PROF']" data-toggle-group="menus">Vous êtes</button><!--
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PROF']" data-toggle-group="menus-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--1 " data-toggle-id="INS-PROF" >
                <div>
                    
                        <div class="menu__level__items">

                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/lyceen" aria-expanded="false">Lycéen</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PROFlyceen']" data-toggle-group="INS-PROF-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-PROFlyceen" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/je-choisis-ma-formation" aria-expanded="false">Je choisis ma formation</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="{{ route('admissions') }}" aria-expanded="false">Inscriptions</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/je-deviens-etudiant" aria-expanded="false">Je deviens étudiant</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/et-apres" aria-expanded="false">Et après</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/nouvel-etudiant" aria-expanded="false">Nouvel étudiant</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/diplome" aria-expanded="false">Diplômé</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/vacataire-enseignant" aria-expanded="false">Vacataire enseignant</a><!--
            
            
            
        

        
        

        
        
            -->
















<!--
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--1    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/journaliste" aria-expanded="false">Journaliste</a><!--
            
            
            
        

        
        
            --><button class="toggler" data-toggle="[data-toggle-id='INS-PROFjour']" data-toggle-group="INS-PROF-toggler" type="button">
                <span class="icon-expand_more more"></span>
                <span class="icon-expand_less less"></span>
            </button><!--
        

        
        
            -->
















    
    
        
        
        
        
            <div class="menu__level  menu__level--2 " data-toggle-id="INS-PROFjour" >
                <div>
                    
                    <ul><!--


        
    

    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/temps-forts" aria-expanded="false">Temps forts</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--first-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/communiques" aria-expanded="false">Communiqués</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    
        
        
        
        

        --><li class="menu__level__item item__level--2    menu__level__item--last-column"><!--

        
            
             
                --><a class="libelle link type_rubrique_0001" href="/chiffres-cles-1" aria-expanded="false">Chiffres clés</a><!--
            
            
            
        

        
        

        
        

        --></li><!--
    

    --></ul><!--

    
    
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
        
            --></div><!--
            
        

            --></div>
        </div><!--
    
	-->

<!--
        

        --></li><!--
    

    --></ul><!--

    
    
	-->


			        <div class="menu__overlay"></div>
			        <div class="separateur"></div>
			    </div><!--
			    













--><div id="recherche-simple">
    <form action="/search" method="get" itemprop="potentialAction" itemscope itemtype="http://schema.org/SearchAction" class="search-form search-form--default">
        <meta itemprop="target" content="/search?beanKey=150bfcee-1f87-11e7-a0e0-b753bedcad22&l=0&q="/>
        <input type="hidden" name="beanKey" value="150bfcee-1f87-11e7-a0e0-b753bedcad22" />
        
            <input type="hidden" name="site" value="INS-ACCUEIL" />
        
        <input type="hidden" name="l" value="0"/>
        <input type="hidden" name="RH" value="INS-ACCUEIL"/>
        <input itemprop="query-input" name="q" role="search" type="text" id="default-MOTS_CLEFS" value="" placeholder="Rechercher" title="Recherche par mots-clés" /><!--
        --><button type="submit" title="Rechercher" value=""><span class="recherche-simple__label">Rechercher</span></button>
    </form>
</div><!--

	    --></div><!--
	 --></div><!--
 --></div>
    @if($hasBanner)
        <div id="bandeau" style="@yield('bandeau_style', 'background-image: url(' . asset(\App\Support\PhotoLibrary::forContext(request()->path())) . '); background-color: #1f234b;')"></div>
    @endif
</header>

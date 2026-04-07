<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportsSeeder extends Seeder
{
    public function run(): void
    {
        $airports = [
            [
                'iata_code' => 'WKK',
                'name' => 'Aleknagik / New Airport',
                'iata_code_name' => 'WKK - Aleknagik / New Airport',
            ],
            [
                'iata_code' => 'HIR',
                'name' => 'Honiara International Airport',
                'iata_code_name' => 'HIR - Honiara International Airport',
            ],
            [
                'iata_code' => 'MUA',
                'name' => 'Munda Airport',
                'iata_code_name' => 'MUA - Munda Airport',
            ],
            [
                'iata_code' => 'INU',
                'name' => 'Nauru International Airport',
                'iata_code_name' => 'INU - Nauru International Airport',
            ],
            [
                'iata_code' => 'AXF',
                'name' => 'Alxa Left Banner Bayanhot Airport',
                'iata_code_name' => 'AXF - Alxa Left Banner Bayanhot Airport',
            ],
            [
                'iata_code' => 'VMU',
                'name' => 'Baimuru Airport',
                'iata_code_name' => 'VMU - Baimuru Airport',
            ],
            [
                'iata_code' => 'BUA',
                'name' => 'Buka Airport',
                'iata_code_name' => 'BUA - Buka Airport',
            ],
            [
                'iata_code' => 'OPU',
                'name' => 'Balimo Airport',
                'iata_code_name' => 'OPU - Balimo Airport',
            ],
            [
                'iata_code' => 'CMU',
                'name' => 'Chimbu Airport',
                'iata_code_name' => 'CMU - Chimbu Airport',
            ],
            [
                'iata_code' => 'DAU',
                'name' => 'Daru Airport',
                'iata_code_name' => 'DAU - Daru Airport',
            ],
            [
                'iata_code' => 'GKA',
                'name' => 'Goroka Airport',
                'iata_code_name' => 'GKA - Goroka Airport',
            ],
            [
                'iata_code' => 'GUR',
                'name' => 'Gurney Airport',
                'iata_code_name' => 'GUR - Gurney Airport',
            ],
            [
                'iata_code' => 'PNP',
                'name' => 'Girua Airport',
                'iata_code_name' => 'PNP - Girua Airport',
            ],
            [
                'iata_code' => 'HKN',
                'name' => 'Hoskins Airport',
                'iata_code_name' => 'HKN - Hoskins Airport',
            ],
            [
                'iata_code' => 'KMA',
                'name' => 'Kerema Airport',
                'iata_code_name' => 'KMA - Kerema Airport',
            ],
            [
                'iata_code' => 'KVG',
                'name' => 'Kavieng Airport',
                'iata_code_name' => 'KVG - Kavieng Airport',
            ],
            [
                'iata_code' => 'MAG',
                'name' => 'Madang Airport',
                'iata_code_name' => 'MAG - Madang Airport',
            ],
            [
                'iata_code' => 'HGU',
                'name' => 'Mount Hagen Kagamuga Airport',
                'iata_code_name' => 'HGU - Mount Hagen Kagamuga Airport',
            ],
            [
                'iata_code' => 'MDU',
                'name' => 'Mendi Airport',
                'iata_code_name' => 'MDU - Mendi Airport',
            ],
            [
                'iata_code' => 'MAS',
                'name' => 'Momote Airport',
                'iata_code_name' => 'MAS - Momote Airport',
            ],
            [
                'iata_code' => 'LAE',
                'name' => 'Nadzab Airport',
                'iata_code_name' => 'LAE - Nadzab Airport',
            ],
            [
                'iata_code' => 'POM',
                'name' => 'Port Moresby Jacksons International Airport',
                'iata_code_name' => 'POM - Port Moresby Jacksons International Airport',
            ],
            [
                'iata_code' => 'RAB',
                'name' => 'Tokua Airport',
                'iata_code_name' => 'RAB - Tokua Airport',
            ],
            [
                'iata_code' => 'VAI',
                'name' => 'Vanimo Airport',
                'iata_code_name' => 'VAI - Vanimo Airport',
            ],
            [
                'iata_code' => 'WBM',
                'name' => 'Wapenamanda Airport',
                'iata_code_name' => 'WBM - Wapenamanda Airport',
            ],
            [
                'iata_code' => 'WWK',
                'name' => 'Wewak International Airport',
                'iata_code_name' => 'WWK - Wewak International Airport',
            ],
            [
                'iata_code' => 'ZXT',
                'name' => 'Zabrat Airport',
                'iata_code_name' => 'ZXT - Zabrat Airport',
            ],
            [
                'iata_code' => 'BCW',
                'name' => 'Benguera Island Airport',
                'iata_code_name' => 'BCW - Benguera Island Airport',
            ],
            [
                'iata_code' => 'JAM',
                'name' => 'Bezmer Air Base',
                'iata_code_name' => 'JAM - Bezmer Air Base',
            ],
            [
                'iata_code' => 'JEG',
                'name' => 'Aasiaat Airport',
                'iata_code_name' => 'JEG - Aasiaat Airport',
            ],
            [
                'iata_code' => 'UAK',
                'name' => 'Narsarsuaq Airport',
                'iata_code_name' => 'UAK - Narsarsuaq Airport',
            ],
            [
                'iata_code' => 'GOH',
                'name' => 'Nuuk Airport',
                'iata_code_name' => 'GOH - Nuuk Airport',
            ],
            [
                'iata_code' => 'JAV',
                'name' => 'Ilulissat Airport',
                'iata_code_name' => 'JAV - Ilulissat Airport',
            ],
            [
                'iata_code' => 'KUS',
                'name' => 'Kulusuk Airport',
                'iata_code_name' => 'KUS - Kulusuk Airport',
            ],
            [
                'iata_code' => 'SFJ',
                'name' => 'Kangerlussuaq Airport',
                'iata_code_name' => 'SFJ - Kangerlussuaq Airport',
            ],
            [
                'iata_code' => 'JHS',
                'name' => 'Sisimiut Airport',
                'iata_code_name' => 'JHS - Sisimiut Airport',
            ],
            [
                'iata_code' => 'THU',
                'name' => 'Pituffik Space Base',
                'iata_code_name' => 'THU - Pituffik Space Base',
            ],
            [
                'iata_code' => 'AEY',
                'name' => 'Akureyri Airport',
                'iata_code_name' => 'AEY - Akureyri Airport',
            ],
            [
                'iata_code' => 'EGS',
                'name' => 'Egilssta冒ir Airport',
                'iata_code_name' => 'EGS - Egilssta冒ir Airport',
            ],
            [
                'iata_code' => 'HFN',
                'name' => 'Hornafj枚r冒ur Airport',
                'iata_code_name' => 'HFN - Hornafj枚r冒ur Airport',
            ],
            [
                'iata_code' => 'HZK',
                'name' => 'H煤sav铆k Airport',
                'iata_code_name' => 'HZK - H煤sav铆k Airport',
            ],
            [
                'iata_code' => 'IFJ',
                'name' => '脥safj枚r冒ur Airport',
                'iata_code_name' => 'IFJ - 脥safj枚r冒ur Airport',
            ],
            [
                'iata_code' => 'KEF',
                'name' => 'Keflavik International Airport',
                'iata_code_name' => 'KEF - Keflavik International Airport',
            ],
            [
                'iata_code' => 'RKV',
                'name' => 'Reykjav铆k Domestic Airport',
                'iata_code_name' => 'RKV - Reykjav铆k Domestic Airport',
            ],
            [
                'iata_code' => 'SIJ',
                'name' => 'Siglufj枚r冒ur Airport',
                'iata_code_name' => 'SIJ - Siglufj枚r冒ur Airport',
            ],
            [
                'iata_code' => 'VEY',
                'name' => 'Vestmannaeyjar Airport',
                'iata_code_name' => 'VEY - Vestmannaeyjar Airport',
            ],
            [
                'iata_code' => 'PRN',
                'name' => 'Pri拧tina Adem Jashari International Airport',
                'iata_code_name' => 'PRN - Pri拧tina Adem Jashari International Airport',
            ],
            [
                'iata_code' => 'VDC',
                'name' => 'Glauber de Andrade Rocha Airport',
                'iata_code_name' => 'VDC - Glauber de Andrade Rocha Airport',
            ],
            [
                'iata_code' => 'BTZ',
                'name' => 'Betong International Airport',
                'iata_code_name' => 'BTZ - Betong International Airport',
            ],
            [
                'iata_code' => 'TXC',
                'name' => 'Orsha Airport - Balbasovo Air Base',
                'iata_code_name' => 'TXC - Orsha Airport - Balbasovo Air Base',
            ],
            [
                'iata_code' => 'CUK',
                'name' => 'Caye Caulker Airport',
                'iata_code_name' => 'CUK - Caye Caulker Airport',
            ],
            [
                'iata_code' => 'CYC',
                'name' => 'Caye Chapel Airport',
                'iata_code_name' => 'CYC - Caye Chapel Airport',
            ],
            [
                'iata_code' => 'CZH',
                'name' => 'Corozal Airport',
                'iata_code_name' => 'CZH - Corozal Airport',
            ],
            [
                'iata_code' => 'DGA',
                'name' => 'Dangriga Airport',
                'iata_code_name' => 'DGA - Dangriga Airport',
            ],
            [
                'iata_code' => 'PND',
                'name' => 'Punta Gorda Airport',
                'iata_code_name' => 'PND - Punta Gorda Airport',
            ],
            [
                'iata_code' => 'SJX',
                'name' => 'Sartaneja Airport',
                'iata_code_name' => 'SJX - Sartaneja Airport',
            ],
            [
                'iata_code' => 'SPR',
                'name' => 'John Greif II Airport',
                'iata_code_name' => 'SPR - John Greif II Airport',
            ],
            [
                'iata_code' => 'TZA',
                'name' => 'Sir Barry Bowen Municipal Airport',
                'iata_code_name' => 'TZA - Sir Barry Bowen Municipal Airport',
            ],
            [
                'iata_code' => 'BZB',
                'name' => 'Bazaruto Island Airport',
                'iata_code_name' => 'BZB - Bazaruto Island Airport',
            ],
            [
                'iata_code' => 'YAA',
                'name' => 'Anahim Lake Airport',
                'iata_code_name' => 'YAA - Anahim Lake Airport',
            ],
            [
                'iata_code' => 'XQU',
                'name' => 'Qualicum Beach Airport',
                'iata_code_name' => 'XQU - Qualicum Beach Airport',
            ],
            [
                'iata_code' => 'YZA',
                'name' => 'Cache Creek-Ashcroft Regional Airport',
                'iata_code_name' => 'YZA - Cache Creek-Ashcroft Regional Airport',
            ],
            [
                'iata_code' => 'ZEL',
                'name' => 'Bella Bella (Campbell Island) Airport',
                'iata_code_name' => 'ZEL - Bella Bella (Campbell Island) Airport',
            ],
            [
                'iata_code' => 'HSC',
                'name' => 'Shaoguan Danxia Airport',
                'iata_code_name' => 'HSC - Shaoguan Danxia Airport',
            ],
            [
                'iata_code' => 'JGS',
                'name' => 'Jinggangshan Airport',
                'iata_code_name' => 'JGS - Jinggangshan Airport',
            ],
            [
                'iata_code' => 'WHN',
                'name' => 'Wuhan Hannan Municipal Airport',
                'iata_code_name' => 'WHN - Wuhan Hannan Municipal Airport',
            ],
            [
                'iata_code' => 'NAY',
                'name' => 'Beijing Nanjiao Airport',
                'iata_code_name' => 'NAY - Beijing Nanjiao Airport',
            ],
            [
                'iata_code' => 'DDR',
                'name' => 'Rikaze Dingri Airport',
                'iata_code_name' => 'DDR - Rikaze Dingri Airport',
            ],
            [
                'iata_code' => 'HQL',
                'name' => 'Tashikuergan Hongqilafu Airport',
                'iata_code_name' => 'HQL - Tashikuergan Hongqilafu Airport',
            ],
            [
                'iata_code' => 'APJ',
                'name' => 'Ali Pulan Airport',
                'iata_code_name' => 'APJ - Ali Pulan Airport',
            ],
            [
                'iata_code' => 'BFY',
                'name' => 'Bengbu Tenghu Airport (U.C.)',
                'iata_code_name' => 'BFY - Bengbu Tenghu Airport (U.C.)',
            ],
            [
                'iata_code' => 'YAG',
                'name' => 'Fort Frances Municipal Airport',
                'iata_code_name' => 'YAG - Fort Frances Municipal Airport',
            ],
            [
                'iata_code' => 'YAH',
                'name' => 'La Grande-4 Airport',
                'iata_code_name' => 'YAH - La Grande-4 Airport',
            ],
            [
                'iata_code' => 'YAM',
                'name' => 'Sault Ste Marie Airport',
                'iata_code_name' => 'YAM - Sault Ste Marie Airport',
            ],
            [
                'iata_code' => 'XKS',
                'name' => 'Kasabonika Airport',
                'iata_code_name' => 'XKS - Kasabonika Airport',
            ],
            [
                'iata_code' => 'YAY',
                'name' => 'St. Anthony Airport',
                'iata_code_name' => 'YAY - St. Anthony Airport',
            ],
            [
                'iata_code' => 'YAZ',
                'name' => 'Tofino / Long Beach Airport',
                'iata_code_name' => 'YAZ - Tofino / Long Beach Airport',
            ],
            [
                'iata_code' => 'YBC',
                'name' => 'Baie-Comeau Airport',
                'iata_code_name' => 'YBC - Baie-Comeau Airport',
            ],
            [
                'iata_code' => 'QBC',
                'name' => 'Bella Coola Airport',
                'iata_code_name' => 'QBC - Bella Coola Airport',
            ],
            [
                'iata_code' => 'YBY',
                'name' => 'Bonnyville Airport',
                'iata_code_name' => 'YBY - Bonnyville Airport',
            ],
            [
                'iata_code' => 'YBG',
                'name' => 'CFB Bagotville / Saguenay-Bagotville Airport',
                'iata_code_name' => 'YBG - CFB Bagotville / Saguenay-Bagotville Airport',
            ],
            [
                'iata_code' => 'YBK',
                'name' => 'Baker Lake Airport',
                'iata_code_name' => 'YBK - Baker Lake Airport',
            ],
            [
                'iata_code' => 'YBL',
                'name' => 'Campbell River Airport',
                'iata_code_name' => 'YBL - Campbell River Airport',
            ],
            [
                'iata_code' => 'YBR',
                'name' => 'Brandon Municipal Airport',
                'iata_code_name' => 'YBR - Brandon Municipal Airport',
            ],
            [
                'iata_code' => 'YBX',
                'name' => 'Lourdes-de-Blanc-Sablon Airport',
                'iata_code_name' => 'YBX - Lourdes-de-Blanc-Sablon Airport',
            ],
            [
                'iata_code' => 'YCB',
                'name' => 'Cambridge Bay Airport',
                'iata_code_name' => 'YCB - Cambridge Bay Airport',
            ],
            [
                'iata_code' => 'YCC',
                'name' => 'Cornwall Regional Airport',
                'iata_code_name' => 'YCC - Cornwall Regional Airport',
            ],
            [
                'iata_code' => 'YCD',
                'name' => 'Nanaimo Airport',
                'iata_code_name' => 'YCD - Nanaimo Airport',
            ],
            [
                'iata_code' => 'YCE',
                'name' => 'Centralia / James T. Field Memorial Aerodrome',
                'iata_code_name' => 'YCE - Centralia / James T. Field Memorial Aerodrome',
            ],
            [
                'iata_code' => 'YCG',
                'name' => 'Castlegar/West Kootenay Regional Airport',
                'iata_code_name' => 'YCG - Castlegar/West Kootenay Regional Airport',
            ],
            [
                'iata_code' => 'YCH',
                'name' => 'Miramichi Airport',
                'iata_code_name' => 'YCH - Miramichi Airport',
            ],
            [
                'iata_code' => 'YCL',
                'name' => 'Charlo Airport',
                'iata_code_name' => 'YCL - Charlo Airport',
            ],
            [
                'iata_code' => 'YCN',
                'name' => 'Cochrane Airport',
                'iata_code_name' => 'YCN - Cochrane Airport',
            ],
            [
                'iata_code' => 'YCQ',
                'name' => 'Chetwynd Airport',
                'iata_code_name' => 'YCQ - Chetwynd Airport',
            ],
            [
                'iata_code' => 'YDA',
                'name' => 'Dawson City Airport',
                'iata_code_name' => 'YDA - Dawson City Airport',
            ],
            [
                'iata_code' => 'YDB',
                'name' => 'Burwash Airport',
                'iata_code_name' => 'YDB - Burwash Airport',
            ],
            [
                'iata_code' => 'YDF',
                'name' => 'Deer Lake Airport',
                'iata_code_name' => 'YDF - Deer Lake Airport',
            ],
            [
                'iata_code' => 'XRR',
                'name' => 'Ross River Airport',
                'iata_code_name' => 'XRR - Ross River Airport',
            ],
            [
                'iata_code' => 'YDN',
                'name' => 'Dauphin Barker Airport',
                'iata_code_name' => 'YDN - Dauphin Barker Airport',
            ],
            [
                'iata_code' => 'YDO',
                'name' => 'Dolbeau-Saint-Felicien Airport',
                'iata_code_name' => 'YDO - Dolbeau-Saint-Felicien Airport',
            ],
            [
                'iata_code' => 'YDQ',
                'name' => 'Dawson Creek Airport',
                'iata_code_name' => 'YDQ - Dawson Creek Airport',
            ],
            [
                'iata_code' => 'YEG',
                'name' => 'Edmonton International Airport',
                'iata_code_name' => 'YEG - Edmonton International Airport',
            ],
            [
                'iata_code' => 'YEL',
                'name' => 'Elliot Lake Municipal Airport',
                'iata_code_name' => 'YEL - Elliot Lake Municipal Airport',
            ],
            [
                'iata_code' => 'YEM',
                'name' => 'Manitoulin East Municipal Airport',
                'iata_code_name' => 'YEM - Manitoulin East Municipal Airport',
            ],
            [
                'iata_code' => 'YEN',
                'name' => 'Estevan Airport',
                'iata_code_name' => 'YEN - Estevan Airport',
            ],
            [
                'iata_code' => 'YET',
                'name' => 'Edson Airport',
                'iata_code_name' => 'YET - Edson Airport',
            ],
            [
                'iata_code' => 'YEV',
                'name' => 'Inuvik Mike Zubko Airport',
                'iata_code_name' => 'YEV - Inuvik Mike Zubko Airport',
            ],
            [
                'iata_code' => 'YEY',
                'name' => 'Amos/Magny Airport',
                'iata_code_name' => 'YEY - Amos/Magny Airport',
            ],
            [
                'iata_code' => 'YFB',
                'name' => 'Iqaluit Airport',
                'iata_code_name' => 'YFB - Iqaluit Airport',
            ],
            [
                'iata_code' => 'YFC',
                'name' => 'Fredericton Airport',
                'iata_code_name' => 'YFC - Fredericton Airport',
            ],
            [
                'iata_code' => 'YFE',
                'name' => 'Forestville Airport',
                'iata_code_name' => 'YFE - Forestville Airport',
            ],
            [
                'iata_code' => 'YTM',
                'name' => 'Mont-Tremblant International Airport',
                'iata_code_name' => 'YTM - Mont-Tremblant International Airport',
            ],
            [
                'iata_code' => 'YFR',
                'name' => 'Fort Resolution Airport',
                'iata_code_name' => 'YFR - Fort Resolution Airport',
            ],
            [
                'iata_code' => 'YFS',
                'name' => 'Fort Simpson Airport',
                'iata_code_name' => 'YFS - Fort Simpson Airport',
            ],
            [
                'iata_code' => 'YGK',
                'name' => 'Kingston Norman Rogers Airport',
                'iata_code_name' => 'YGK - Kingston Norman Rogers Airport',
            ],
            [
                'iata_code' => 'YGL',
                'name' => 'La Grande Rivi猫re Airport',
                'iata_code_name' => 'YGL - La Grande Rivi猫re Airport',
            ],
            [
                'iata_code' => 'YGM',
                'name' => 'Gimli Industrial Park Airport',
                'iata_code_name' => 'YGM - Gimli Industrial Park Airport',
            ],
            [
                'iata_code' => 'YGP',
                'name' => 'Michel-Pouliot Gasp茅 Airport',
                'iata_code_name' => 'YGP - Michel-Pouliot Gasp茅 Airport',
            ],
            [
                'iata_code' => 'YGQ',
                'name' => 'Geraldton Greenstone Regional Airport',
                'iata_code_name' => 'YGQ - Geraldton Greenstone Regional Airport',
            ],
            [
                'iata_code' => 'YGR',
                'name' => '脦les-de-la-Madeleine Airport',
                'iata_code_name' => 'YGR - 脦les-de-la-Madeleine Airport',
            ],
            [
                'iata_code' => 'YGV',
                'name' => 'Havre-Saint-Pierre Airport',
                'iata_code_name' => 'YGV - Havre-Saint-Pierre Airport',
            ],
            [
                'iata_code' => 'YGW',
                'name' => 'Kuujjuarapik Airport',
                'iata_code_name' => 'YGW - Kuujjuarapik Airport',
            ],
            [
                'iata_code' => 'YHD',
                'name' => 'Dryden Regional Airport',
                'iata_code_name' => 'YHD - Dryden Regional Airport',
            ],
            [
                'iata_code' => 'YHF',
                'name' => 'Hearst Ren茅 Fontaine Municipal Airport',
                'iata_code_name' => 'YHF - Hearst Ren茅 Fontaine Municipal Airport',
            ],
            [
                'iata_code' => 'YHM',
                'name' => 'John C. Munro Hamilton International Airport',
                'iata_code_name' => 'YHM - John C. Munro Hamilton International Airport',
            ],
            [
                'iata_code' => 'YHN',
                'name' => 'Hornepayne Municipal Airport',
                'iata_code_name' => 'YHN - Hornepayne Municipal Airport',
            ],
            [
                'iata_code' => 'YHT',
                'name' => 'Haines Junction Airport',
                'iata_code_name' => 'YHT - Haines Junction Airport',
            ],
            [
                'iata_code' => 'YHU',
                'name' => 'Montr茅al / Saint-Hubert Metropolitan Airport',
                'iata_code_name' => 'YHU - Montr茅al / Saint-Hubert Metropolitan Airport',
            ],
            [
                'iata_code' => 'YHY',
                'name' => 'Hay River / Merlyn Carter Airport',
                'iata_code_name' => 'YHY - Hay River / Merlyn Carter Airport',
            ],
            [
                'iata_code' => 'YHZ',
                'name' => 'Halifax / Stanfield International Airport',
                'iata_code_name' => 'YHZ - Halifax / Stanfield International Airport',
            ],
            [
                'iata_code' => 'YIB',
                'name' => 'Atikokan Municipal Airport',
                'iata_code_name' => 'YIB - Atikokan Municipal Airport',
            ],
            [
                'iata_code' => 'YDG',
                'name' => 'Digby / Annapolis Regional Airport',
                'iata_code_name' => 'YDG - Digby / Annapolis Regional Airport',
            ],
            [
                'iata_code' => 'YIF',
                'name' => 'St Augustin Airport',
                'iata_code_name' => 'YIF - St Augustin Airport',
            ],
            [
                'iata_code' => 'YIV',
                'name' => 'Island Lake Airport',
                'iata_code_name' => 'YIV - Island Lake Airport',
            ],
            [
                'iata_code' => 'YJF',
                'name' => 'Fort Liard Airport',
                'iata_code_name' => 'YJF - Fort Liard Airport',
            ],
            [
                'iata_code' => 'YJN',
                'name' => 'St Jean Airport',
                'iata_code_name' => 'YJN - St Jean Airport',
            ],
            [
                'iata_code' => 'YJT',
                'name' => 'Dymond Airport',
                'iata_code_name' => 'YJT - Dymond Airport',
            ],
            [
                'iata_code' => 'YKA',
                'name' => 'Kamloops John Moose Fulton Field Regional Airport',
                'iata_code_name' => 'YKA - Kamloops John Moose Fulton Field Regional Airport',
            ],
            [
                'iata_code' => 'YKF',
                'name' => 'Region of Waterloo International Airport',
                'iata_code_name' => 'YKF - Region of Waterloo International Airport',
            ],
            [
                'iata_code' => 'YKJ',
                'name' => 'Key Lake Airport',
                'iata_code_name' => 'YKJ - Key Lake Airport',
            ],
            [
                'iata_code' => 'YKL',
                'name' => 'Schefferville Airport',
                'iata_code_name' => 'YKL - Schefferville Airport',
            ],
            [
                'iata_code' => 'YKD',
                'name' => 'Kincardine Municipal Airport',
                'iata_code_name' => 'YKD - Kincardine Municipal Airport',
            ],
            [
                'iata_code' => 'YKX',
                'name' => 'Kirkland Lake Airport',
                'iata_code_name' => 'YKX - Kirkland Lake Airport',
            ],
            [
                'iata_code' => 'YKY',
                'name' => 'Kindersley Airport',
                'iata_code_name' => 'YKY - Kindersley Airport',
            ],
            [
                'iata_code' => 'YLD',
                'name' => 'Chapleau Airport',
                'iata_code_name' => 'YLD - Chapleau Airport',
            ],
            [
                'iata_code' => 'YLJ',
                'name' => 'Meadow Lake Airport',
                'iata_code_name' => 'YLJ - Meadow Lake Airport',
            ],
            [
                'iata_code' => 'YLL',
                'name' => 'Lloydminster Airport',
                'iata_code_name' => 'YLL - Lloydminster Airport',
            ],
            [
                'iata_code' => 'YLR',
                'name' => 'Leaf Rapids Airport',
                'iata_code_name' => 'YLR - Leaf Rapids Airport',
            ],
            [
                'iata_code' => 'YLK',
                'name' => 'Barrie-Lake Simcoe Regional Airport',
                'iata_code_name' => 'YLK - Barrie-Lake Simcoe Regional Airport',
            ],
            [
                'iata_code' => 'YLT',
                'name' => 'Alert Airport',
                'iata_code_name' => 'YLT - Alert Airport',
            ],
            [
                'iata_code' => 'YLW',
                'name' => 'Kelowna International Airport',
                'iata_code_name' => 'YLW - Kelowna International Airport',
            ],
            [
                'iata_code' => 'YMA',
                'name' => 'Mayo Airport',
                'iata_code_name' => 'YMA - Mayo Airport',
            ],
            [
                'iata_code' => 'YME',
                'name' => 'Matane Airport',
                'iata_code_name' => 'YME - Matane Airport',
            ],
            [
                'iata_code' => 'YMG',
                'name' => 'Manitouwadge Airport',
                'iata_code_name' => 'YMG - Manitouwadge Airport',
            ],
            [
                'iata_code' => 'YMJ',
                'name' => 'Moose Jaw Air Vice Marshal C. M. McEwen Airport',
                'iata_code_name' => 'YMJ - Moose Jaw Air Vice Marshal C. M. McEwen Airport',
            ],
            [
                'iata_code' => 'YML',
                'name' => 'Charlevoix Airport',
                'iata_code_name' => 'YML - Charlevoix Airport',
            ],
            [
                'iata_code' => 'YMM',
                'name' => 'Fort McMurray Airport',
                'iata_code_name' => 'YMM - Fort McMurray Airport',
            ],
            [
                'iata_code' => 'YMO',
                'name' => 'Moosonee Airport',
                'iata_code_name' => 'YMO - Moosonee Airport',
            ],
            [
                'iata_code' => 'YMT',
                'name' => 'Chapais Airport',
                'iata_code_name' => 'YMT - Chapais Airport',
            ],
            [
                'iata_code' => 'YMX',
                'name' => 'Montreal International (Mirabel) Airport',
                'iata_code_name' => 'YMX - Montreal International (Mirabel) Airport',
            ],
            [
                'iata_code' => 'YNA',
                'name' => 'Natashquan Airport',
                'iata_code_name' => 'YNA - Natashquan Airport',
            ],
            [
                'iata_code' => 'YND',
                'name' => 'Ottawa / Gatineau Airport',
                'iata_code_name' => 'YND - Ottawa / Gatineau Airport',
            ],
            [
                'iata_code' => 'YLY',
                'name' => 'Langley Airport',
                'iata_code_name' => 'YLY - Langley Airport',
            ],
            [
                'iata_code' => 'YNL',
                'name' => 'Points North Landing Airport',
                'iata_code_name' => 'YNL - Points North Landing Airport',
            ],
            [
                'iata_code' => 'YNM',
                'name' => 'Matagami Airport',
                'iata_code_name' => 'YNM - Matagami Airport',
            ],
            [
                'iata_code' => 'YOA',
                'name' => 'Ekati Airport',
                'iata_code_name' => 'YOA - Ekati Airport',
            ],
            [
                'iata_code' => 'YOD',
                'name' => 'CFB Cold Lake',
                'iata_code_name' => 'YOD - CFB Cold Lake',
            ],
            [
                'iata_code' => 'YOJ',
                'name' => 'High Level Airport',
                'iata_code_name' => 'YOJ - High Level Airport',
            ],
            [
                'iata_code' => 'YOO',
                'name' => 'Oshawa Executive Airport',
                'iata_code_name' => 'YOO - Oshawa Executive Airport',
            ],
            [
                'iata_code' => 'YOP',
                'name' => 'Rainbow Lake Airport',
                'iata_code_name' => 'YOP - Rainbow Lake Airport',
            ],
            [
                'iata_code' => 'YOS',
                'name' => 'Owen Sound / Billy Bishop Regional Airport',
                'iata_code_name' => 'YOS - Owen Sound / Billy Bishop Regional Airport',
            ],
            [
                'iata_code' => 'YOW',
                'name' => 'Ottawa Macdonald-Cartier International Airport',
                'iata_code_name' => 'YOW - Ottawa Macdonald-Cartier International Airport',
            ],
            [
                'iata_code' => 'YPA',
                'name' => 'Prince Albert Glass Field',
                'iata_code_name' => 'YPA - Prince Albert Glass Field',
            ],
            [
                'iata_code' => 'YPS',
                'name' => 'Port Hawkesbury Airport',
                'iata_code_name' => 'YPS - Port Hawkesbury Airport',
            ],
            [
                'iata_code' => 'YPE',
                'name' => 'Peace River Airport',
                'iata_code_name' => 'YPE - Peace River Airport',
            ],
            [
                'iata_code' => 'YPG',
                'name' => 'Portage-la-Prairie / Southport Airport',
                'iata_code_name' => 'YPG - Portage-la-Prairie / Southport Airport',
            ],
            [
                'iata_code' => 'YPL',
                'name' => 'Pickle Lake Airport',
                'iata_code_name' => 'YPL - Pickle Lake Airport',
            ],
            [
                'iata_code' => 'YPN',
                'name' => 'Port-Menier Airport',
                'iata_code_name' => 'YPN - Port-Menier Airport',
            ],
            [
                'iata_code' => 'YPQ',
                'name' => 'Peterborough Municipal Airport',
                'iata_code_name' => 'YPQ - Peterborough Municipal Airport',
            ],
            [
                'iata_code' => 'YPR',
                'name' => 'Prince Rupert Airport',
                'iata_code_name' => 'YPR - Prince Rupert Airport',
            ],
            [
                'iata_code' => 'YPW',
                'name' => 'Powell River Airport',
                'iata_code_name' => 'YPW - Powell River Airport',
            ],
            [
                'iata_code' => 'YPX',
                'name' => 'Puvirnituq Airport',
                'iata_code_name' => 'YPX - Puvirnituq Airport',
            ],
            [
                'iata_code' => 'YPY',
                'name' => 'Fort Chipewyan Airport',
                'iata_code_name' => 'YPY - Fort Chipewyan Airport',
            ],
            [
                'iata_code' => 'YPZ',
                'name' => 'Burns Lake Airport',
                'iata_code_name' => 'YPZ - Burns Lake Airport',
            ],
            [
                'iata_code' => 'YQA',
                'name' => 'Muskoka Airport',
                'iata_code_name' => 'YQA - Muskoka Airport',
            ],
            [
                'iata_code' => 'YQB',
                'name' => 'Quebec Jean Lesage International Airport',
                'iata_code_name' => 'YQB - Quebec Jean Lesage International Airport',
            ],
            [
                'iata_code' => 'YQD',
                'name' => 'The Pas Airport',
                'iata_code_name' => 'YQD - The Pas Airport',
            ],
            [
                'iata_code' => 'YQF',
                'name' => 'Red Deer Regional Airport',
                'iata_code_name' => 'YQF - Red Deer Regional Airport',
            ],
            [
                'iata_code' => 'YQG',
                'name' => 'Windsor Airport',
                'iata_code_name' => 'YQG - Windsor Airport',
            ],
            [
                'iata_code' => 'YQH',
                'name' => 'Watson Lake Airport',
                'iata_code_name' => 'YQH - Watson Lake Airport',
            ],
            [
                'iata_code' => 'YQI',
                'name' => 'Yarmouth Airport',
                'iata_code_name' => 'YQI - Yarmouth Airport',
            ],
            [
                'iata_code' => 'YQK',
                'name' => 'Kenora Airport',
                'iata_code_name' => 'YQK - Kenora Airport',
            ],
            [
                'iata_code' => 'YQL',
                'name' => 'Lethbridge County Airport',
                'iata_code_name' => 'YQL - Lethbridge County Airport',
            ],
            [
                'iata_code' => 'YQM',
                'name' => 'Greater Moncton Rom茅o LeBlanc International Airport',
                'iata_code_name' => 'YQM - Greater Moncton Rom茅o LeBlanc International Airport',
            ],
            [
                'iata_code' => 'YQN',
                'name' => 'Nakina Airport',
                'iata_code_name' => 'YQN - Nakina Airport',
            ],
            [
                'iata_code' => 'YQQ',
                'name' => 'Comox Valley Airport / CFB Comox',
                'iata_code_name' => 'YQQ - Comox Valley Airport / CFB Comox',
            ],
            [
                'iata_code' => 'YQR',
                'name' => 'Regina International Airport',
                'iata_code_name' => 'YQR - Regina International Airport',
            ],
            [
                'iata_code' => 'YQS',
                'name' => 'St Thomas Municipal Airport',
                'iata_code_name' => 'YQS - St Thomas Municipal Airport',
            ],
            [
                'iata_code' => 'YQT',
                'name' => 'Thunder Bay Airport',
                'iata_code_name' => 'YQT - Thunder Bay Airport',
            ],
            [
                'iata_code' => 'YQU',
                'name' => 'Grande Prairie Airport',
                'iata_code_name' => 'YQU - Grande Prairie Airport',
            ],
            [
                'iata_code' => 'YQV',
                'name' => 'Yorkton Municipal Airport',
                'iata_code_name' => 'YQV - Yorkton Municipal Airport',
            ],
            [
                'iata_code' => 'YQW',
                'name' => 'North Battleford Airport',
                'iata_code_name' => 'YQW - North Battleford Airport',
            ],
            [
                'iata_code' => 'YQX',
                'name' => 'Gander International Airport / CFB Gander',
                'iata_code_name' => 'YQX - Gander International Airport / CFB Gander',
            ],
            [
                'iata_code' => 'YQY',
                'name' => 'Sydney / J.A. Douglas McCurdy Airport',
                'iata_code_name' => 'YQY - Sydney / J.A. Douglas McCurdy Airport',
            ],
            [
                'iata_code' => 'YQZ',
                'name' => 'Quesnel Airport',
                'iata_code_name' => 'YQZ - Quesnel Airport',
            ],
            [
                'iata_code' => 'YRB',
                'name' => 'Resolute Bay Airport',
                'iata_code_name' => 'YRB - Resolute Bay Airport',
            ],
            [
                'iata_code' => 'YRI',
                'name' => 'Rivi猫re-du-Loup Airport',
                'iata_code_name' => 'YRI - Rivi猫re-du-Loup Airport',
            ],
            [
                'iata_code' => 'YRJ',
                'name' => 'Roberval Airport',
                'iata_code_name' => 'YRJ - Roberval Airport',
            ],
            [
                'iata_code' => 'YRL',
                'name' => 'Red Lake Airport',
                'iata_code_name' => 'YRL - Red Lake Airport',
            ],
            [
                'iata_code' => 'YRO',
                'name' => 'Ottawa / Rockcliffe Airport',
                'iata_code_name' => 'YRO - Ottawa / Rockcliffe Airport',
            ],
            [
                'iata_code' => 'YRQ',
                'name' => 'Trois-Rivi猫res Airport',
                'iata_code_name' => 'YRQ - Trois-Rivi猫res Airport',
            ],
            [
                'iata_code' => 'YRT',
                'name' => 'Rankin Inlet Airport',
                'iata_code_name' => 'YRT - Rankin Inlet Airport',
            ],
            [
                'iata_code' => 'YRV',
                'name' => 'Revelstoke Airport',
                'iata_code_name' => 'YRV - Revelstoke Airport',
            ],
            [
                'iata_code' => 'YSB',
                'name' => 'Sudbury Airport',
                'iata_code_name' => 'YSB - Sudbury Airport',
            ],
            [
                'iata_code' => 'YSC',
                'name' => 'Sherbrooke Airport',
                'iata_code_name' => 'YSC - Sherbrooke Airport',
            ],
            [
                'iata_code' => 'YSF',
                'name' => 'Stony Rapids Airport',
                'iata_code_name' => 'YSF - Stony Rapids Airport',
            ],
            [
                'iata_code' => 'YSH',
                'name' => 'Smiths Falls-Montague (Russ Beach) Airport',
                'iata_code_name' => 'YSH - Smiths Falls-Montague (Russ Beach) Airport',
            ],
            [
                'iata_code' => 'YSJ',
                'name' => 'Saint John Airport',
                'iata_code_name' => 'YSJ - Saint John Airport',
            ],
            [
                'iata_code' => 'YSL',
                'name' => 'Saint-L茅onard Airport',
                'iata_code_name' => 'YSL - Saint-L茅onard Airport',
            ],
            [
                'iata_code' => 'YSM',
                'name' => 'Fort Smith Airport',
                'iata_code_name' => 'YSM - Fort Smith Airport',
            ],
            [
                'iata_code' => 'YCM',
                'name' => 'Niagara District Airport',
                'iata_code_name' => 'YCM - Niagara District Airport',
            ],
            [
                'iata_code' => 'YSP',
                'name' => 'Marathon Airport',
                'iata_code_name' => 'YSP - Marathon Airport',
            ],
            [
                'iata_code' => 'YSU',
                'name' => 'Summerside Airport',
                'iata_code_name' => 'YSU - Summerside Airport',
            ],
            [
                'iata_code' => 'YTA',
                'name' => 'Pembroke Airport',
                'iata_code_name' => 'YTA - Pembroke Airport',
            ],
            [
                'iata_code' => 'YTF',
                'name' => 'Alma Airport',
                'iata_code_name' => 'YTF - Alma Airport',
            ],
            [
                'iata_code' => 'YTH',
                'name' => 'Thompson Airport',
                'iata_code_name' => 'YTH - Thompson Airport',
            ],
            [
                'iata_code' => 'YTR',
                'name' => 'CFB Trenton',
                'iata_code_name' => 'YTR - CFB Trenton',
            ],
            [
                'iata_code' => 'YTS',
                'name' => 'Timmins/Victor M. Power',
                'iata_code_name' => 'YTS - Timmins/Victor M. Power',
            ],
            [
                'iata_code' => 'YTZ',
                'name' => 'Billy Bishop Toronto City Centre Airport',
                'iata_code_name' => 'YTZ - Billy Bishop Toronto City Centre Airport',
            ],
            [
                'iata_code' => 'YUL',
                'name' => 'Montreal / Pierre Elliott Trudeau International Airport',
                'iata_code_name' => 'YUL - Montreal / Pierre Elliott Trudeau International Airport',
            ],
            [
                'iata_code' => 'YUX',
                'name' => 'Hall Beach Airport',
                'iata_code_name' => 'YUX - Hall Beach Airport',
            ],
            [
                'iata_code' => 'YUY',
                'name' => 'Rouyn Noranda Airport',
                'iata_code_name' => 'YUY - Rouyn Noranda Airport',
            ],
            [
                'iata_code' => 'YVB',
                'name' => 'Bonaventure Airport',
                'iata_code_name' => 'YVB - Bonaventure Airport',
            ],
            [
                'iata_code' => 'YVC',
                'name' => 'La Ronge Airport',
                'iata_code_name' => 'YVC - La Ronge Airport',
            ],
            [
                'iata_code' => 'YVE',
                'name' => 'Vernon Regional Airport',
                'iata_code_name' => 'YVE - Vernon Regional Airport',
            ],
            [
                'iata_code' => 'YVO',
                'name' => 'Val-d\'Or Airport',
                'iata_code_name' => 'YVO - Val-d\'Or Airport',
            ],
            [
                'iata_code' => 'YVP',
                'name' => 'Kuujjuaq Airport',
                'iata_code_name' => 'YVP - Kuujjuaq Airport',
            ],
            [
                'iata_code' => 'YVQ',
                'name' => 'Norman Wells Airport',
                'iata_code_name' => 'YVQ - Norman Wells Airport',
            ],
            [
                'iata_code' => 'YVR',
                'name' => 'Vancouver International Airport',
                'iata_code_name' => 'YVR - Vancouver International Airport',
            ],
            [
                'iata_code' => 'YVV',
                'name' => 'Wiarton Airport',
                'iata_code_name' => 'YVV - Wiarton Airport',
            ],
            [
                'iata_code' => 'YWG',
                'name' => 'Winnipeg / James Armstrong Richardson International Airport',
                'iata_code_name' => 'YWG - Winnipeg / James Armstrong Richardson International Airport',
            ],
            [
                'iata_code' => 'YWK',
                'name' => 'Wabush Airport',
                'iata_code_name' => 'YWK - Wabush Airport',
            ],
            [
                'iata_code' => 'YWL',
                'name' => 'Williams Lake Airport',
                'iata_code_name' => 'YWL - Williams Lake Airport',
            ],
            [
                'iata_code' => 'YWY',
                'name' => 'Wrigley Airport',
                'iata_code_name' => 'YWY - Wrigley Airport',
            ],
            [
                'iata_code' => 'YXC',
                'name' => 'Cranbrook/Canadian Rockies International Airport',
                'iata_code_name' => 'YXC - Cranbrook/Canadian Rockies International Airport',
            ],
            [
                'iata_code' => 'YXE',
                'name' => 'Saskatoon John G. Diefenbaker International Airport',
                'iata_code_name' => 'YXE - Saskatoon John G. Diefenbaker International Airport',
            ],
            [
                'iata_code' => 'YXH',
                'name' => 'Medicine Hat Regional Airport',
                'iata_code_name' => 'YXH - Medicine Hat Regional Airport',
            ],
            [
                'iata_code' => 'YXJ',
                'name' => 'Fort St John / North Peace Regional Airport',
                'iata_code_name' => 'YXJ - Fort St John / North Peace Regional Airport',
            ],
            [
                'iata_code' => 'YXK',
                'name' => 'Rimouski Airport',
                'iata_code_name' => 'YXK - Rimouski Airport',
            ],
            [
                'iata_code' => 'YXL',
                'name' => 'Sioux Lookout Airport',
                'iata_code_name' => 'YXL - Sioux Lookout Airport',
            ],
            [
                'iata_code' => 'YXQ',
                'name' => 'Beaver Creek Airport',
                'iata_code_name' => 'YXQ - Beaver Creek Airport',
            ],
            [
                'iata_code' => 'YXR',
                'name' => 'Earlton (Timiskaming Regional) Airport',
                'iata_code_name' => 'YXR - Earlton (Timiskaming Regional) Airport',
            ],
            [
                'iata_code' => 'YXS',
                'name' => 'Prince George Airport',
                'iata_code_name' => 'YXS - Prince George Airport',
            ],
            [
                'iata_code' => 'YXT',
                'name' => 'Northwest Regional Airport Terrace-Kitimat',
                'iata_code_name' => 'YXT - Northwest Regional Airport Terrace-Kitimat',
            ],
            [
                'iata_code' => 'YXU',
                'name' => 'London Airport',
                'iata_code_name' => 'YXU - London Airport',
            ],
            [
                'iata_code' => 'YXX',
                'name' => 'Abbotsford International Airport',
                'iata_code_name' => 'YXX - Abbotsford International Airport',
            ],
            [
                'iata_code' => 'YXY',
                'name' => 'Whitehorse / Erik Nielsen International Airport',
                'iata_code_name' => 'YXY - Whitehorse / Erik Nielsen International Airport',
            ],
            [
                'iata_code' => 'YXZ',
                'name' => 'Wawa Airport',
                'iata_code_name' => 'YXZ - Wawa Airport',
            ],
            [
                'iata_code' => 'YYB',
                'name' => 'North Bay Jack Garland Airport',
                'iata_code_name' => 'YYB - North Bay Jack Garland Airport',
            ],
            [
                'iata_code' => 'YYC',
                'name' => 'Calgary International Airport',
                'iata_code_name' => 'YYC - Calgary International Airport',
            ],
            [
                'iata_code' => 'YYD',
                'name' => 'Smithers Airport',
                'iata_code_name' => 'YYD - Smithers Airport',
            ],
            [
                'iata_code' => 'YYE',
                'name' => 'Fort Nelson Airport',
                'iata_code_name' => 'YYE - Fort Nelson Airport',
            ],
            [
                'iata_code' => 'YYF',
                'name' => 'Penticton Airport',
                'iata_code_name' => 'YYF - Penticton Airport',
            ],
            [
                'iata_code' => 'YYG',
                'name' => 'Charlottetown Airport',
                'iata_code_name' => 'YYG - Charlottetown Airport',
            ],
            [
                'iata_code' => 'YYJ',
                'name' => 'Victoria International Airport',
                'iata_code_name' => 'YYJ - Victoria International Airport',
            ],
            [
                'iata_code' => 'YYL',
                'name' => 'Lynn Lake Airport',
                'iata_code_name' => 'YYL - Lynn Lake Airport',
            ],
            [
                'iata_code' => 'YYN',
                'name' => 'Swift Current Airport',
                'iata_code_name' => 'YYN - Swift Current Airport',
            ],
            [
                'iata_code' => 'YYQ',
                'name' => 'Churchill Airport',
                'iata_code_name' => 'YYQ - Churchill Airport',
            ],
            [
                'iata_code' => 'YYR',
                'name' => 'Goose Bay Airport',
                'iata_code_name' => 'YYR - Goose Bay Airport',
            ],
            [
                'iata_code' => 'YYT',
                'name' => 'St. John\'s International Airport',
                'iata_code_name' => 'YYT - St. John\'s International Airport',
            ],
            [
                'iata_code' => 'YYU',
                'name' => 'Kapuskasing Airport',
                'iata_code_name' => 'YYU - Kapuskasing Airport',
            ],
            [
                'iata_code' => 'YYW',
                'name' => 'Armstrong Airport',
                'iata_code_name' => 'YYW - Armstrong Airport',
            ],
            [
                'iata_code' => 'YYY',
                'name' => 'Mont Joli Airport',
                'iata_code_name' => 'YYY - Mont Joli Airport',
            ],
            [
                'iata_code' => 'YYZ',
                'name' => 'Toronto Lester B. Pearson International Airport',
                'iata_code_name' => 'YYZ - Toronto Lester B. Pearson International Airport',
            ],
            [
                'iata_code' => 'YZE',
                'name' => 'Gore Bay Manitoulin Airport',
                'iata_code_name' => 'YZE - Gore Bay Manitoulin Airport',
            ],
            [
                'iata_code' => 'YZF',
                'name' => 'Yellowknife International Airport',
                'iata_code_name' => 'YZF - Yellowknife International Airport',
            ],
            [
                'iata_code' => 'YZH',
                'name' => 'Slave Lake Airport',
                'iata_code_name' => 'YZH - Slave Lake Airport',
            ],
            [
                'iata_code' => 'YZP',
                'name' => 'Sandspit Airport',
                'iata_code_name' => 'YZP - Sandspit Airport',
            ],
            [
                'iata_code' => 'YZR',
                'name' => 'Chris Hadfield Airport',
                'iata_code_name' => 'YZR - Chris Hadfield Airport',
            ],
            [
                'iata_code' => 'YZS',
                'name' => 'Coral Harbour Airport',
                'iata_code_name' => 'YZS - Coral Harbour Airport',
            ],
            [
                'iata_code' => 'YZT',
                'name' => 'Port Hardy Airport',
                'iata_code_name' => 'YZT - Port Hardy Airport',
            ],
            [
                'iata_code' => 'YZU',
                'name' => 'Whitecourt Airport',
                'iata_code_name' => 'YZU - Whitecourt Airport',
            ],
            [
                'iata_code' => 'YZV',
                'name' => 'Sept-脦les Airport',
                'iata_code_name' => 'YZV - Sept-脦les Airport',
            ],
            [
                'iata_code' => 'YZW',
                'name' => 'Teslin Airport',
                'iata_code_name' => 'YZW - Teslin Airport',
            ],
            [
                'iata_code' => 'YZX',
                'name' => 'CFB Greenwood',
                'iata_code_name' => 'YZX - CFB Greenwood',
            ],
            [
                'iata_code' => 'YSN',
                'name' => 'Shuswap Regional Airport',
                'iata_code_name' => 'YSN - Shuswap Regional Airport',
            ],
            [
                'iata_code' => 'YDT',
                'name' => 'Boundary Bay Airport',
                'iata_code_name' => 'YDT - Boundary Bay Airport',
            ],
            [
                'iata_code' => 'ZBF',
                'name' => 'Bathurst Airport',
                'iata_code_name' => 'ZBF - Bathurst Airport',
            ],
            [
                'iata_code' => 'ZBM',
                'name' => 'Bromont (Roland D茅sourdy) Airport',
                'iata_code_name' => 'ZBM - Bromont (Roland D茅sourdy) Airport',
            ],
            [
                'iata_code' => 'KES',
                'name' => 'Kelsey Airport',
                'iata_code_name' => 'KES - Kelsey Airport',
            ],
            [
                'iata_code' => 'ZFA',
                'name' => 'Faro Airport',
                'iata_code_name' => 'ZFA - Faro Airport',
            ],
            [
                'iata_code' => 'ZGF',
                'name' => 'Grand Forks Airport',
                'iata_code_name' => 'ZGF - Grand Forks Airport',
            ],
            [
                'iata_code' => 'ZJG',
                'name' => 'Jenpeg Airport',
                'iata_code_name' => 'ZJG - Jenpeg Airport',
            ],
            [
                'iata_code' => 'ZJN',
                'name' => 'Swan River Airport',
                'iata_code_name' => 'ZJN - Swan River Airport',
            ],
            [
                'iata_code' => 'YTD',
                'name' => 'Thicket Portage Airport',
                'iata_code_name' => 'YTD - Thicket Portage Airport',
            ],
            [
                'iata_code' => 'PIW',
                'name' => 'Pikwitonei Airport',
                'iata_code_name' => 'PIW - Pikwitonei Airport',
            ],
            [
                'iata_code' => 'ZMT',
                'name' => 'Masset Airport',
                'iata_code_name' => 'ZMT - Masset Airport',
            ],
            [
                'iata_code' => 'WPC',
                'name' => 'Pincher Creek Airport',
                'iata_code_name' => 'WPC - Pincher Creek Airport',
            ],
            [
                'iata_code' => 'ZSJ',
                'name' => 'Sandy Lake Airport',
                'iata_code_name' => 'ZSJ - Sandy Lake Airport',
            ],
            [
                'iata_code' => 'ZST',
                'name' => 'Stewart Airport',
                'iata_code_name' => 'ZST - Stewart Airport',
            ],
            [
                'iata_code' => 'ZUC',
                'name' => 'Ignace Municipal Airport',
                'iata_code_name' => 'ZUC - Ignace Municipal Airport',
            ],
            [
                'iata_code' => 'BUJ',
                'name' => 'Bou Saada Airport',
                'iata_code_name' => 'BUJ - Bou Saada Airport',
            ],
            [
                'iata_code' => 'BJA',
                'name' => 'Soummam鈥揂bane Ramdane Airport',
                'iata_code_name' => 'BJA - Soummam鈥揂bane Ramdane Airport',
            ],
            [
                'iata_code' => 'ALG',
                'name' => 'Houari Boumediene Airport',
                'iata_code_name' => 'ALG - Houari Boumediene Airport',
            ],
            [
                'iata_code' => 'DJG',
                'name' => 'Djanet Inedbirene Airport',
                'iata_code_name' => 'DJG - Djanet Inedbirene Airport',
            ],
            [
                'iata_code' => 'VVZ',
                'name' => 'Illizi Takhamalt Airport',
                'iata_code_name' => 'VVZ - Illizi Takhamalt Airport',
            ],
            [
                'iata_code' => 'QSF',
                'name' => 'Ain Arnat Airport',
                'iata_code_name' => 'QSF - Ain Arnat Airport',
            ],
            [
                'iata_code' => 'TMR',
                'name' => 'Aguenar 鈥?Hadj Bey Akhamok Airport',
                'iata_code_name' => 'TMR - Aguenar 鈥?Hadj Bey Akhamok Airport',
            ],
            [
                'iata_code' => 'GJL',
                'name' => 'Jijel Ferhat Abbas Airport',
                'iata_code_name' => 'GJL - Jijel Ferhat Abbas Airport',
            ],
            [
                'iata_code' => 'MZW',
                'name' => 'Mecheria Airport',
                'iata_code_name' => 'MZW - Mecheria Airport',
            ],
            [
                'iata_code' => 'AAE',
                'name' => 'Annaba Rabah Bitat Airport',
                'iata_code_name' => 'AAE - Annaba Rabah Bitat Airport',
            ],
            [
                'iata_code' => 'CZL',
                'name' => 'Mohamed Boudiaf International Airport',
                'iata_code_name' => 'CZL - Mohamed Boudiaf International Airport',
            ],
            [
                'iata_code' => 'TEE',
                'name' => 'Cheikh Larbi T茅bessi Airport',
                'iata_code_name' => 'TEE - Cheikh Larbi T茅bessi Airport',
            ],
            [
                'iata_code' => 'BLJ',
                'name' => 'Batna Mostefa Ben Boulaid Airport',
                'iata_code_name' => 'BLJ - Batna Mostefa Ben Boulaid Airport',
            ],
            [
                'iata_code' => 'HRM',
                'name' => 'Hassi R\'Mel Airport',
                'iata_code_name' => 'HRM - Hassi R\'Mel Airport',
            ],
            [
                'iata_code' => 'TID',
                'name' => 'Abdelhafid Boussouf Bou Chekif Airport',
                'iata_code_name' => 'TID - Abdelhafid Boussouf Bou Chekif Airport',
            ],
            [
                'iata_code' => 'TIN',
                'name' => 'Tindouf Airport',
                'iata_code_name' => 'TIN - Tindouf Airport',
            ],
            [
                'iata_code' => 'CFK',
                'name' => 'Chlef Aboubakr Belkaid International Airport',
                'iata_code_name' => 'CFK - Chlef Aboubakr Belkaid International Airport',
            ],
            [
                'iata_code' => 'TAF',
                'name' => 'Oran Tafraoui Airport',
                'iata_code_name' => 'TAF - Oran Tafraoui Airport',
            ],
            [
                'iata_code' => 'TLM',
                'name' => 'Zenata 鈥?Messali El Hadj Airport',
                'iata_code_name' => 'TLM - Zenata 鈥?Messali El Hadj Airport',
            ],
            [
                'iata_code' => 'ORN',
                'name' => 'Oran Es-S茅nia (Ahmed Ben Bella) International Airport',
                'iata_code_name' => 'ORN - Oran Es-S茅nia (Ahmed Ben Bella) International Airport',
            ],
            [
                'iata_code' => 'CBH',
                'name' => 'B茅char Boudghene Ben Ali Lotfi Airport',
                'iata_code_name' => 'CBH - B茅char Boudghene Ben Ali Lotfi Airport',
            ],
            [
                'iata_code' => 'MUW',
                'name' => 'Ghriss Airport',
                'iata_code_name' => 'MUW - Ghriss Airport',
            ],
            [
                'iata_code' => 'AZR',
                'name' => 'Touat Cheikh Sidi Mohamed Belkebir Airport',
                'iata_code_name' => 'AZR - Touat Cheikh Sidi Mohamed Belkebir Airport',
            ],
            [
                'iata_code' => 'BSK',
                'name' => 'Biskra - Mohamed Khider Airport',
                'iata_code_name' => 'BSK - Biskra - Mohamed Khider Airport',
            ],
            [
                'iata_code' => 'ELG',
                'name' => 'El Golea Airport',
                'iata_code_name' => 'ELG - El Golea Airport',
            ],
            [
                'iata_code' => 'GHA',
                'name' => 'Noum茅rat - Moufdi Zakaria Airport',
                'iata_code_name' => 'GHA - Noum茅rat - Moufdi Zakaria Airport',
            ],
            [
                'iata_code' => 'HME',
                'name' => 'Hassi Messaoud-Oued Irara Krim Belkacem Airport',
                'iata_code_name' => 'HME - Hassi Messaoud-Oued Irara Krim Belkacem Airport',
            ],
            [
                'iata_code' => 'INZ',
                'name' => 'In Salah Airport',
                'iata_code_name' => 'INZ - In Salah Airport',
            ],
            [
                'iata_code' => 'TGR',
                'name' => 'Touggourt Sidi Madhi Airport',
                'iata_code_name' => 'TGR - Touggourt Sidi Madhi Airport',
            ],
            [
                'iata_code' => 'LOO',
                'name' => 'Laghouat - Molay Ahmed Medeghri Airport',
                'iata_code_name' => 'LOO - Laghouat - Molay Ahmed Medeghri Airport',
            ],
            [
                'iata_code' => 'ELU',
                'name' => 'Guemar Airport - 賲胤丕乇 賯賲丕乇 亘丕賱賵丕丿賷',
                'iata_code_name' => 'ELU - Guemar Airport - 賲胤丕乇 賯賲丕乇 亘丕賱賵丕丿賷',
            ],
            [
                'iata_code' => 'TMX',
                'name' => 'Timimoun Airport',
                'iata_code_name' => 'TMX - Timimoun Airport',
            ],
            [
                'iata_code' => 'OGX',
                'name' => 'Ain Beida Airport',
                'iata_code_name' => 'OGX - Ain Beida Airport',
            ],
            [
                'iata_code' => 'IAM',
                'name' => 'Zarzaitine - In Am茅nas Airport',
                'iata_code_name' => 'IAM - Zarzaitine - In Am茅nas Airport',
            ],
            [
                'iata_code' => 'COO',
                'name' => 'Cadjehoun Airport',
                'iata_code_name' => 'COO - Cadjehoun Airport',
            ],
            [
                'iata_code' => 'OUA',
                'name' => 'Ouagadougou Airport',
                'iata_code_name' => 'OUA - Ouagadougou Airport',
            ],
            [
                'iata_code' => 'BOY',
                'name' => 'Bobo Dioulasso Airport',
                'iata_code_name' => 'BOY - Bobo Dioulasso Airport',
            ],
            [
                'iata_code' => 'ACC',
                'name' => 'Kotoka International Airport',
                'iata_code_name' => 'ACC - Kotoka International Airport',
            ],
            [
                'iata_code' => 'TML',
                'name' => 'Tamale Airport',
                'iata_code_name' => 'TML - Tamale Airport',
            ],
            [
                'iata_code' => 'KMS',
                'name' => 'Kumasi Airport',
                'iata_code_name' => 'KMS - Kumasi Airport',
            ],
            [
                'iata_code' => 'NYI',
                'name' => 'Sunyani Airport',
                'iata_code_name' => 'NYI - Sunyani Airport',
            ],
            [
                'iata_code' => 'TKD',
                'name' => 'Takoradi Airport',
                'iata_code_name' => 'TKD - Takoradi Airport',
            ],
            [
                'iata_code' => 'ABJ',
                'name' => 'F茅lix-Houphou毛t-Boigny International Airport',
                'iata_code_name' => 'ABJ - F茅lix-Houphou毛t-Boigny International Airport',
            ],
            [
                'iata_code' => 'BYK',
                'name' => 'Bouak茅 Airport',
                'iata_code_name' => 'BYK - Bouak茅 Airport',
            ],
            [
                'iata_code' => 'DJO',
                'name' => 'Daloa Airport',
                'iata_code_name' => 'DJO - Daloa Airport',
            ],
            [
                'iata_code' => 'HGO',
                'name' => 'Korhogo Airport',
                'iata_code_name' => 'HGO - Korhogo Airport',
            ],
            [
                'iata_code' => 'MJC',
                'name' => 'Man Airport',
                'iata_code_name' => 'MJC - Man Airport',
            ],
            [
                'iata_code' => 'SPY',
                'name' => 'San Pedro Airport',
                'iata_code_name' => 'SPY - San Pedro Airport',
            ],
            [
                'iata_code' => 'ASK',
                'name' => 'Yamoussoukro Airport',
                'iata_code_name' => 'ASK - Yamoussoukro Airport',
            ],
            [
                'iata_code' => 'ABV',
                'name' => 'Nnamdi Azikiwe International Airport',
                'iata_code_name' => 'ABV - Nnamdi Azikiwe International Airport',
            ],
            [
                'iata_code' => 'QUO',
                'name' => 'Akwa Ibom International Airport',
                'iata_code_name' => 'QUO - Akwa Ibom International Airport',
            ],
            [
                'iata_code' => 'AKR',
                'name' => 'Akure Airport',
                'iata_code_name' => 'AKR - Akure Airport',
            ],
            [
                'iata_code' => 'ABB',
                'name' => 'Asaba International Airport',
                'iata_code_name' => 'ABB - Asaba International Airport',
            ],
            [
                'iata_code' => 'BCU',
                'name' => 'Sir Abubakar Tafawa Balewa International Airport',
                'iata_code_name' => 'BCU - Sir Abubakar Tafawa Balewa International Airport',
            ],
            [
                'iata_code' => 'BNI',
                'name' => 'Benin Airport',
                'iata_code_name' => 'BNI - Benin Airport',
            ],
            [
                'iata_code' => 'CBQ',
                'name' => 'Margaret Ekpo International Airport',
                'iata_code_name' => 'CBQ - Margaret Ekpo International Airport',
            ],
            [
                'iata_code' => 'ENU',
                'name' => 'Akanu Ibiam International Airport',
                'iata_code_name' => 'ENU - Akanu Ibiam International Airport',
            ],
            [
                'iata_code' => 'GMO',
                'name' => 'Gombe Lawanti International Airport',
                'iata_code_name' => 'GMO - Gombe Lawanti International Airport',
            ],
            [
                'iata_code' => 'IBA',
                'name' => 'Ibadan Airport',
                'iata_code_name' => 'IBA - Ibadan Airport',
            ],
            [
                'iata_code' => 'ILR',
                'name' => 'Ilorin International Airport',
                'iata_code_name' => 'ILR - Ilorin International Airport',
            ],
            [
                'iata_code' => 'QOW',
                'name' => 'Sam Mbakwe International Airport',
                'iata_code_name' => 'QOW - Sam Mbakwe International Airport',
            ],
            [
                'iata_code' => 'JOS',
                'name' => 'Yakubu Gowon Airport',
                'iata_code_name' => 'JOS - Yakubu Gowon Airport',
            ],
            [
                'iata_code' => 'KAD',
                'name' => 'Kaduna Airport',
                'iata_code_name' => 'KAD - Kaduna Airport',
            ],
            [
                'iata_code' => 'KAN',
                'name' => 'Mallam Aminu International Airport',
                'iata_code_name' => 'KAN - Mallam Aminu International Airport',
            ],
            [
                'iata_code' => 'MIU',
                'name' => 'Maiduguri International Airport',
                'iata_code_name' => 'MIU - Maiduguri International Airport',
            ],
            [
                'iata_code' => 'MDI',
                'name' => 'Makurdi Airport',
                'iata_code_name' => 'MDI - Makurdi Airport',
            ],
            [
                'iata_code' => 'LOS',
                'name' => 'Murtala Muhammed International Airport',
                'iata_code_name' => 'LOS - Murtala Muhammed International Airport',
            ],
            [
                'iata_code' => 'MXJ',
                'name' => 'Minna Airport',
                'iata_code_name' => 'MXJ - Minna Airport',
            ],
            [
                'iata_code' => 'PHC',
                'name' => 'Port Harcourt International Airport',
                'iata_code_name' => 'PHC - Port Harcourt International Airport',
            ],
            [
                'iata_code' => 'SKO',
                'name' => 'Sadiq Abubakar III International Airport',
                'iata_code_name' => 'SKO - Sadiq Abubakar III International Airport',
            ],
            [
                'iata_code' => 'QRW',
                'name' => 'Warri Airport',
                'iata_code_name' => 'QRW - Warri Airport',
            ],
            [
                'iata_code' => 'YOL',
                'name' => 'Yola Airport',
                'iata_code_name' => 'YOL - Yola Airport',
            ],
            [
                'iata_code' => 'ZAR',
                'name' => 'Zaria Airport',
                'iata_code_name' => 'ZAR - Zaria Airport',
            ],
            [
                'iata_code' => 'MFQ',
                'name' => 'Maradi Airport',
                'iata_code_name' => 'MFQ - Maradi Airport',
            ],
            [
                'iata_code' => 'NIM',
                'name' => 'Diori Hamani International Airport',
                'iata_code_name' => 'NIM - Diori Hamani International Airport',
            ],
            [
                'iata_code' => 'THZ',
                'name' => 'Tahoua Airport',
                'iata_code_name' => 'THZ - Tahoua Airport',
            ],
            [
                'iata_code' => 'AJY',
                'name' => 'Mano Dayak International Airport',
                'iata_code_name' => 'AJY - Mano Dayak International Airport',
            ],
            [
                'iata_code' => 'ZND',
                'name' => 'Zinder Airport',
                'iata_code_name' => 'ZND - Zinder Airport',
            ],
            [
                'iata_code' => 'TBJ',
                'name' => 'Tabarka-A茂n Draham International Airport',
                'iata_code_name' => 'TBJ - Tabarka-A茂n Draham International Airport',
            ],
            [
                'iata_code' => 'MIR',
                'name' => 'Monastir Habib Bourguiba International Airport',
                'iata_code_name' => 'MIR - Monastir Habib Bourguiba International Airport',
            ],
            [
                'iata_code' => 'NBE',
                'name' => 'Enfidha - Hammamet International Airport',
                'iata_code_name' => 'NBE - Enfidha - Hammamet International Airport',
            ],
            [
                'iata_code' => 'TUN',
                'name' => 'Tunis Carthage International Airport',
                'iata_code_name' => 'TUN - Tunis Carthage International Airport',
            ],
            [
                'iata_code' => 'GAF',
                'name' => 'Gafsa Ksar International Airport',
                'iata_code_name' => 'GAF - Gafsa Ksar International Airport',
            ],
            [
                'iata_code' => 'GAE',
                'name' => 'Gab猫s Matmata International Airport',
                'iata_code_name' => 'GAE - Gab猫s Matmata International Airport',
            ],
            [
                'iata_code' => 'DJE',
                'name' => 'Djerba Zarzis International Airport',
                'iata_code_name' => 'DJE - Djerba Zarzis International Airport',
            ],
            [
                'iata_code' => 'EBM',
                'name' => 'El Borma Airport',
                'iata_code_name' => 'EBM - El Borma Airport',
            ],
            [
                'iata_code' => 'SFA',
                'name' => 'Sfax Thyna International Airport',
                'iata_code_name' => 'SFA - Sfax Thyna International Airport',
            ],
            [
                'iata_code' => 'TOE',
                'name' => 'Tozeur Nefta International Airport',
                'iata_code_name' => 'TOE - Tozeur Nefta International Airport',
            ],
            [
                'iata_code' => 'LRL',
                'name' => 'Niamtougou International Airport',
                'iata_code_name' => 'LRL - Niamtougou International Airport',
            ],
            [
                'iata_code' => 'LFW',
                'name' => 'Lom茅鈥揟okoin International Airport',
                'iata_code_name' => 'LFW - Lom茅鈥揟okoin International Airport',
            ],
            [
                'iata_code' => 'ANR',
                'name' => 'Antwerp International Airport (Deurne)',
                'iata_code_name' => 'ANR - Antwerp International Airport (Deurne)',
            ],
            [
                'iata_code' => 'BRU',
                'name' => 'Brussels Airport',
                'iata_code_name' => 'BRU - Brussels Airport',
            ],
            [
                'iata_code' => 'CRL',
                'name' => 'Brussels South Charleroi Airport',
                'iata_code_name' => 'CRL - Brussels South Charleroi Airport',
            ],
            [
                'iata_code' => 'KJK',
                'name' => 'Flanders International Airport Kortrijk-Wevelgem',
                'iata_code_name' => 'KJK - Flanders International Airport Kortrijk-Wevelgem',
            ],
            [
                'iata_code' => 'LGG',
                'name' => 'Li猫ge Airport',
                'iata_code_name' => 'LGG - Li猫ge Airport',
            ],
            [
                'iata_code' => 'OST',
                'name' => 'Oostende-Brugge International Airport',
                'iata_code_name' => 'OST - Oostende-Brugge International Airport',
            ],
            [
                'iata_code' => 'AOC',
                'name' => 'Leipzig鈥揂ltenburg Airport',
                'iata_code_name' => 'AOC - Leipzig鈥揂ltenburg Airport',
            ],
            [
                'iata_code' => 'HDF',
                'name' => 'Heringsdorf Airport',
                'iata_code_name' => 'HDF - Heringsdorf Airport',
            ],
            [
                'iata_code' => 'FNB',
                'name' => 'Neubrandenburg Trollenhagen Airport',
                'iata_code_name' => 'FNB - Neubrandenburg Trollenhagen Airport',
            ],
            [
                'iata_code' => 'BER',
                'name' => 'Berlin Brandenburg Airport',
                'iata_code_name' => 'BER - Berlin Brandenburg Airport',
            ],
            [
                'iata_code' => 'DRS',
                'name' => 'Dresden Airport',
                'iata_code_name' => 'DRS - Dresden Airport',
            ],
            [
                'iata_code' => 'ERF',
                'name' => 'Erfurt-Weimar Airport',
                'iata_code_name' => 'ERF - Erfurt-Weimar Airport',
            ],
            [
                'iata_code' => 'FRA',
                'name' => 'Frankfurt Airport',
                'iata_code_name' => 'FRA - Frankfurt Airport',
            ],
            [
                'iata_code' => 'FMO',
                'name' => 'M眉nster Osnabr眉ck Airport',
                'iata_code_name' => 'FMO - M眉nster Osnabr眉ck Airport',
            ],
            [
                'iata_code' => 'HAM',
                'name' => 'Hamburg Helmut Schmidt Airport',
                'iata_code_name' => 'HAM - Hamburg Helmut Schmidt Airport',
            ],
            [
                'iata_code' => 'CGN',
                'name' => 'Cologne Bonn Airport',
                'iata_code_name' => 'CGN - Cologne Bonn Airport',
            ],
            [
                'iata_code' => 'DUS',
                'name' => 'D眉sseldorf Airport',
                'iata_code_name' => 'DUS - D眉sseldorf Airport',
            ],
            [
                'iata_code' => 'MUC',
                'name' => 'Munich Airport',
                'iata_code_name' => 'MUC - Munich Airport',
            ],
            [
                'iata_code' => 'NUE',
                'name' => 'Nuremberg Airport',
                'iata_code_name' => 'NUE - Nuremberg Airport',
            ],
            [
                'iata_code' => 'LEJ',
                'name' => 'Leipzig/Halle Airport',
                'iata_code_name' => 'LEJ - Leipzig/Halle Airport',
            ],
            [
                'iata_code' => 'SCN',
                'name' => 'Saarbr眉cken Airport',
                'iata_code_name' => 'SCN - Saarbr眉cken Airport',
            ],
            [
                'iata_code' => 'STR',
                'name' => 'Stuttgart Airport',
                'iata_code_name' => 'STR - Stuttgart Airport',
            ],
            [
                'iata_code' => 'HAJ',
                'name' => 'Hannover Airport',
                'iata_code_name' => 'HAJ - Hannover Airport',
            ],
            [
                'iata_code' => 'BRE',
                'name' => 'Bremen Airport',
                'iata_code_name' => 'BRE - Bremen Airport',
            ],
            [
                'iata_code' => 'HHN',
                'name' => 'Frankfurt-Hahn Airport',
                'iata_code_name' => 'HHN - Frankfurt-Hahn Airport',
            ],
            [
                'iata_code' => 'MHG',
                'name' => 'Mannheim-City Airport',
                'iata_code_name' => 'MHG - Mannheim-City Airport',
            ],
            [
                'iata_code' => 'EIB',
                'name' => 'Eisenach-Kindel Airport',
                'iata_code_name' => 'EIB - Eisenach-Kindel Airport',
            ],
            [
                'iata_code' => 'SGE',
                'name' => 'Siegerland Airport',
                'iata_code_name' => 'SGE - Siegerland Airport',
            ],
            [
                'iata_code' => 'XFW',
                'name' => 'Hamburg-Finkenwerder Airport',
                'iata_code_name' => 'XFW - Hamburg-Finkenwerder Airport',
            ],
            [
                'iata_code' => 'KEL',
                'name' => 'Kiel-Holtenau Airport',
                'iata_code_name' => 'KEL - Kiel-Holtenau Airport',
            ],
            [
                'iata_code' => 'LBC',
                'name' => 'L眉beck Blankensee Airport',
                'iata_code_name' => 'LBC - L眉beck Blankensee Airport',
            ],
            [
                'iata_code' => 'FMM',
                'name' => 'Memmingen Allgau Airport',
                'iata_code_name' => 'FMM - Memmingen Allgau Airport',
            ],
            [
                'iata_code' => 'MGL',
                'name' => 'M枚nchengladbach Airport',
                'iata_code_name' => 'MGL - M枚nchengladbach Airport',
            ],
            [
                'iata_code' => 'PAD',
                'name' => 'Paderborn Lippstadt Airport',
                'iata_code_name' => 'PAD - Paderborn Lippstadt Airport',
            ],
            [
                'iata_code' => 'NRN',
                'name' => 'Weeze Airport',
                'iata_code_name' => 'NRN - Weeze Airport',
            ],
            [
                'iata_code' => 'DTM',
                'name' => 'Dortmund Airport',
                'iata_code_name' => 'DTM - Dortmund Airport',
            ],
            [
                'iata_code' => 'AGB',
                'name' => 'Augsburg Airport',
                'iata_code_name' => 'AGB - Augsburg Airport',
            ],
            [
                'iata_code' => 'OBF',
                'name' => 'Oberpfaffenhofen Airport',
                'iata_code_name' => 'OBF - Oberpfaffenhofen Airport',
            ],
            [
                'iata_code' => 'FDH',
                'name' => 'Friedrichshafen Airport',
                'iata_code_name' => 'FDH - Friedrichshafen Airport',
            ],
            [
                'iata_code' => 'BYU',
                'name' => 'Bayreuth Airport',
                'iata_code_name' => 'BYU - Bayreuth Airport',
            ],
            [
                'iata_code' => 'HOQ',
                'name' => 'Hof-Plauen Airport',
                'iata_code_name' => 'HOQ - Hof-Plauen Airport',
            ],
            [
                'iata_code' => 'FKB',
                'name' => 'Karlsruhe Baden-Baden Airport',
                'iata_code_name' => 'FKB - Karlsruhe Baden-Baden Airport',
            ],
            [
                'iata_code' => 'LHA',
                'name' => 'Lahr Airport',
                'iata_code_name' => 'LHA - Lahr Airport',
            ],
            [
                'iata_code' => 'BWE',
                'name' => 'Braunschweig-Wolfsburg Airport',
                'iata_code_name' => 'BWE - Braunschweig-Wolfsburg Airport',
            ],
            [
                'iata_code' => 'KSF',
                'name' => 'Kassel Airport',
                'iata_code_name' => 'KSF - Kassel Airport',
            ],
            [
                'iata_code' => 'GWT',
                'name' => 'Westerland Sylt Airport',
                'iata_code_name' => 'GWT - Westerland Sylt Airport',
            ],
            [
                'iata_code' => 'KDL',
                'name' => 'K盲rdla Airport',
                'iata_code_name' => 'KDL - K盲rdla Airport',
            ],
            [
                'iata_code' => 'URE',
                'name' => 'Kuressaare Airport',
                'iata_code_name' => 'URE - Kuressaare Airport',
            ],
            [
                'iata_code' => 'EPU',
                'name' => 'P盲rnu Airport',
                'iata_code_name' => 'EPU - P盲rnu Airport',
            ],
            [
                'iata_code' => 'EES',
                'name' => 'Berenice International Airport / Banas Cape Air Base',
                'iata_code_name' => 'EES - Berenice International Airport / Banas Cape Air Base',
            ],
            [
                'iata_code' => 'TLL',
                'name' => 'Lennart Meri Tallinn Airport',
                'iata_code_name' => 'TLL - Lennart Meri Tallinn Airport',
            ],
            [
                'iata_code' => 'TAY',
                'name' => 'Tartu Airport',
                'iata_code_name' => 'TAY - Tartu Airport',
            ],
            [
                'iata_code' => 'ENF',
                'name' => 'Enontekio Airport',
                'iata_code_name' => 'ENF - Enontekio Airport',
            ],
            [
                'iata_code' => 'KEV',
                'name' => 'Halli Airport',
                'iata_code_name' => 'KEV - Halli Airport',
            ],
            [
                'iata_code' => 'HEL',
                'name' => 'Helsinki Vantaa Airport',
                'iata_code_name' => 'HEL - Helsinki Vantaa Airport',
            ],
            [
                'iata_code' => 'KTQ',
                'name' => 'Kitee Airport',
                'iata_code_name' => 'KTQ - Kitee Airport',
            ],
            [
                'iata_code' => 'IVL',
                'name' => 'Ivalo Airport',
                'iata_code_name' => 'IVL - Ivalo Airport',
            ],
            [
                'iata_code' => 'JOE',
                'name' => 'Joensuu Airport',
                'iata_code_name' => 'JOE - Joensuu Airport',
            ],
            [
                'iata_code' => 'JYV',
                'name' => 'Jyv盲skyl盲 Airport',
                'iata_code_name' => 'JYV - Jyv盲skyl盲 Airport',
            ],
            [
                'iata_code' => 'KAU',
                'name' => 'Kauhava Airfield',
                'iata_code_name' => 'KAU - Kauhava Airfield',
            ],
            [
                'iata_code' => 'KEM',
                'name' => 'Kemi-Tornio Airport',
                'iata_code_name' => 'KEM - Kemi-Tornio Airport',
            ],
            [
                'iata_code' => 'KAJ',
                'name' => 'Kajaani Airport',
                'iata_code_name' => 'KAJ - Kajaani Airport',
            ],
            [
                'iata_code' => 'KHJ',
                'name' => 'Kauhajoki Airfield',
                'iata_code_name' => 'KHJ - Kauhajoki Airfield',
            ],
            [
                'iata_code' => 'KOK',
                'name' => 'Kokkola-Pietarsaari Airport',
                'iata_code_name' => 'KOK - Kokkola-Pietarsaari Airport',
            ],
            [
                'iata_code' => 'KAO',
                'name' => 'Kuusamo Airport',
                'iata_code_name' => 'KAO - Kuusamo Airport',
            ],
            [
                'iata_code' => 'KTT',
                'name' => 'Kittil盲 Airport',
                'iata_code_name' => 'KTT - Kittil盲 Airport',
            ],
            [
                'iata_code' => 'KUO',
                'name' => 'Kuopio Airport',
                'iata_code_name' => 'KUO - Kuopio Airport',
            ],
            [
                'iata_code' => 'LPP',
                'name' => 'Lappeenranta Airport',
                'iata_code_name' => 'LPP - Lappeenranta Airport',
            ],
            [
                'iata_code' => 'MHQ',
                'name' => 'Mariehamn Airport',
                'iata_code_name' => 'MHQ - Mariehamn Airport',
            ],
            [
                'iata_code' => 'MIK',
                'name' => 'Mikkeli Airport',
                'iata_code_name' => 'MIK - Mikkeli Airport',
            ],
            [
                'iata_code' => 'OUL',
                'name' => 'Oulu Airport',
                'iata_code_name' => 'OUL - Oulu Airport',
            ],
            [
                'iata_code' => 'POR',
                'name' => 'Pori Airport',
                'iata_code_name' => 'POR - Pori Airport',
            ],
            [
                'iata_code' => 'RVN',
                'name' => 'Rovaniemi Airport',
                'iata_code_name' => 'RVN - Rovaniemi Airport',
            ],
            [
                'iata_code' => 'SVL',
                'name' => 'Savonlinna Airport',
                'iata_code_name' => 'SVL - Savonlinna Airport',
            ],
            [
                'iata_code' => 'SJY',
                'name' => 'Sein盲joki Airport',
                'iata_code_name' => 'SJY - Sein盲joki Airport',
            ],
            [
                'iata_code' => 'SOT',
                'name' => 'Sodankyla Airport',
                'iata_code_name' => 'SOT - Sodankyla Airport',
            ],
            [
                'iata_code' => 'TMP',
                'name' => 'Tampere-Pirkkala Airport',
                'iata_code_name' => 'TMP - Tampere-Pirkkala Airport',
            ],
            [
                'iata_code' => 'TKU',
                'name' => 'Turku Airport',
                'iata_code_name' => 'TKU - Turku Airport',
            ],
            [
                'iata_code' => 'UTI',
                'name' => 'Utti Air Base',
                'iata_code_name' => 'UTI - Utti Air Base',
            ],
            [
                'iata_code' => 'VAA',
                'name' => 'Vaasa Airport',
                'iata_code_name' => 'VAA - Vaasa Airport',
            ],
            [
                'iata_code' => 'VRK',
                'name' => 'Varkaus Airport',
                'iata_code_name' => 'VRK - Varkaus Airport',
            ],
            [
                'iata_code' => 'YLI',
                'name' => 'Ylivieska Airfield',
                'iata_code_name' => 'YLI - Ylivieska Airfield',
            ],
            [
                'iata_code' => 'BFS',
                'name' => 'Belfast International Airport',
                'iata_code_name' => 'BFS - Belfast International Airport',
            ],
            [
                'iata_code' => 'ENK',
                'name' => 'Enniskillen/St Angelo Airport',
                'iata_code_name' => 'ENK - Enniskillen/St Angelo Airport',
            ],
            [
                'iata_code' => 'BHD',
                'name' => 'George Best Belfast City Airport',
                'iata_code_name' => 'BHD - George Best Belfast City Airport',
            ],
            [
                'iata_code' => 'LDY',
                'name' => 'City of Derry Airport',
                'iata_code_name' => 'LDY - City of Derry Airport',
            ],
            [
                'iata_code' => 'BHX',
                'name' => 'Birmingham Airport',
                'iata_code_name' => 'BHX - Birmingham Airport',
            ],
            [
                'iata_code' => 'CVT',
                'name' => 'Coventry Airport',
                'iata_code_name' => 'CVT - Coventry Airport',
            ],
            [
                'iata_code' => 'GLO',
                'name' => 'Gloucestershire Airport',
                'iata_code_name' => 'GLO - Gloucestershire Airport',
            ],
            [
                'iata_code' => 'NQT',
                'name' => 'Nottingham City Airport',
                'iata_code_name' => 'NQT - Nottingham City Airport',
            ],
            [
                'iata_code' => 'MAN',
                'name' => 'Manchester Airport',
                'iata_code_name' => 'MAN - Manchester Airport',
            ],
            [
                'iata_code' => 'YEO',
                'name' => 'RNAS Yeovilton',
                'iata_code_name' => 'YEO - RNAS Yeovilton',
            ],
            [
                'iata_code' => 'CAL',
                'name' => 'Campbeltown Airport',
                'iata_code_name' => 'CAL - Campbeltown Airport',
            ],
            [
                'iata_code' => 'EOI',
                'name' => 'Eday Airport',
                'iata_code_name' => 'EOI - Eday Airport',
            ],
            [
                'iata_code' => 'HAW',
                'name' => 'Haverfordwest Airport',
                'iata_code_name' => 'HAW - Haverfordwest Airport',
            ],
            [
                'iata_code' => 'CWL',
                'name' => 'Cardiff International Airport',
                'iata_code_name' => 'CWL - Cardiff International Airport',
            ],
            [
                'iata_code' => 'SWS',
                'name' => 'Swansea Airport',
                'iata_code_name' => 'SWS - Swansea Airport',
            ],
            [
                'iata_code' => 'BRS',
                'name' => 'Bristol Airport',
                'iata_code_name' => 'BRS - Bristol Airport',
            ],
            [
                'iata_code' => 'LPL',
                'name' => 'Liverpool John Lennon Airport',
                'iata_code_name' => 'LPL - Liverpool John Lennon Airport',
            ],
            [
                'iata_code' => 'LTN',
                'name' => 'London Luton Airport',
                'iata_code_name' => 'LTN - London Luton Airport',
            ],
            [
                'iata_code' => 'BOH',
                'name' => 'Bournemouth Airport',
                'iata_code_name' => 'BOH - Bournemouth Airport',
            ],
            [
                'iata_code' => 'SOU',
                'name' => 'Southampton Airport',
                'iata_code_name' => 'SOU - Southampton Airport',
            ],
            [
                'iata_code' => 'NQY',
                'name' => 'Cornwall Airport Newquay',
                'iata_code_name' => 'NQY - Cornwall Airport Newquay',
            ],
            [
                'iata_code' => 'ACI',
                'name' => 'Alderney Airport',
                'iata_code_name' => 'ACI - Alderney Airport',
            ],
            [
                'iata_code' => 'GCI',
                'name' => 'Guernsey Airport',
                'iata_code_name' => 'GCI - Guernsey Airport',
            ],
            [
                'iata_code' => 'JER',
                'name' => 'Jersey Airport',
                'iata_code_name' => 'JER - Jersey Airport',
            ],
            [
                'iata_code' => 'ESH',
                'name' => 'Brighton City Airport',
                'iata_code_name' => 'ESH - Brighton City Airport',
            ],
            [
                'iata_code' => 'BQH',
                'name' => 'London Biggin Hill Airport',
                'iata_code_name' => 'BQH - London Biggin Hill Airport',
            ],
            [
                'iata_code' => 'LGW',
                'name' => 'London Gatwick Airport',
                'iata_code_name' => 'LGW - London Gatwick Airport',
            ],
            [
                'iata_code' => 'LCY',
                'name' => 'London City Airport',
                'iata_code_name' => 'LCY - London City Airport',
            ],
            [
                'iata_code' => 'FAB',
                'name' => 'Farnborough Airport',
                'iata_code_name' => 'FAB - Farnborough Airport',
            ],
            [
                'iata_code' => 'BBS',
                'name' => 'Blackbushe Airport',
                'iata_code_name' => 'BBS - Blackbushe Airport',
            ],
            [
                'iata_code' => 'LHR',
                'name' => 'London Heathrow Airport',
                'iata_code_name' => 'LHR - London Heathrow Airport',
            ],
            [
                'iata_code' => 'SEN',
                'name' => 'London Southend Airport',
                'iata_code_name' => 'SEN - London Southend Airport',
            ],
            [
                'iata_code' => 'LYX',
                'name' => 'Lydd London Ashford Airport',
                'iata_code_name' => 'LYX - Lydd London Ashford Airport',
            ],
            [
                'iata_code' => 'CAX',
                'name' => 'Carlisle Lake District Airport',
                'iata_code_name' => 'CAX - Carlisle Lake District Airport',
            ],
            [
                'iata_code' => 'BLK',
                'name' => 'Blackpool Airport',
                'iata_code_name' => 'BLK - Blackpool Airport',
            ],
            [
                'iata_code' => 'HUY',
                'name' => 'Humberside Airport',
                'iata_code_name' => 'HUY - Humberside Airport',
            ],
            [
                'iata_code' => 'BWF',
                'name' => 'Barrow Walney Island Airport',
                'iata_code_name' => 'BWF - Barrow Walney Island Airport',
            ],
            [
                'iata_code' => 'LBA',
                'name' => 'Leeds Bradford Airport',
                'iata_code_name' => 'LBA - Leeds Bradford Airport',
            ],
            [
                'iata_code' => 'WRT',
                'name' => 'Warton Aerodrome',
                'iata_code_name' => 'WRT - Warton Aerodrome',
            ],
            [
                'iata_code' => 'CEG',
                'name' => 'Hawarden Airport',
                'iata_code_name' => 'CEG - Hawarden Airport',
            ],
            [
                'iata_code' => 'IOM',
                'name' => 'Isle of Man Airport',
                'iata_code_name' => 'IOM - Isle of Man Airport',
            ],
            [
                'iata_code' => 'NCL',
                'name' => 'Newcastle International Airport',
                'iata_code_name' => 'NCL - Newcastle International Airport',
            ],
            [
                'iata_code' => 'MME',
                'name' => 'Teesside International Airport',
                'iata_code_name' => 'MME - Teesside International Airport',
            ],
            [
                'iata_code' => 'EMA',
                'name' => 'East Midlands Airport',
                'iata_code_name' => 'EMA - East Midlands Airport',
            ],
            [
                'iata_code' => 'VLY',
                'name' => 'Anglesey Airport',
                'iata_code_name' => 'VLY - Anglesey Airport',
            ],
            [
                'iata_code' => 'KOI',
                'name' => 'Kirkwall Airport',
                'iata_code_name' => 'KOI - Kirkwall Airport',
            ],
            [
                'iata_code' => 'LSI',
                'name' => 'Sumburgh Airport',
                'iata_code_name' => 'LSI - Sumburgh Airport',
            ],
            [
                'iata_code' => 'WIC',
                'name' => 'Wick John O\'Groats Airport',
                'iata_code_name' => 'WIC - Wick John O\'Groats Airport',
            ],
            [
                'iata_code' => 'ABZ',
                'name' => 'Aberdeen International Airport',
                'iata_code_name' => 'ABZ - Aberdeen International Airport',
            ],
            [
                'iata_code' => 'INV',
                'name' => 'Inverness Airport',
                'iata_code_name' => 'INV - Inverness Airport',
            ],
            [
                'iata_code' => 'GLA',
                'name' => 'Glasgow Airport',
                'iata_code_name' => 'GLA - Glasgow Airport',
            ],
            [
                'iata_code' => 'EDI',
                'name' => 'Edinburgh Airport',
                'iata_code_name' => 'EDI - Edinburgh Airport',
            ],
            [
                'iata_code' => 'ILY',
                'name' => 'Islay Airport',
                'iata_code_name' => 'ILY - Islay Airport',
            ],
            [
                'iata_code' => 'PIK',
                'name' => 'Glasgow Prestwick Airport',
                'iata_code_name' => 'PIK - Glasgow Prestwick Airport',
            ],
            [
                'iata_code' => 'BEB',
                'name' => 'Benbecula Airport',
                'iata_code_name' => 'BEB - Benbecula Airport',
            ],
            [
                'iata_code' => 'DND',
                'name' => 'Dundee Airport',
                'iata_code_name' => 'DND - Dundee Airport',
            ],
            [
                'iata_code' => 'SYY',
                'name' => 'Stornoway Airport',
                'iata_code_name' => 'SYY - Stornoway Airport',
            ],
            [
                'iata_code' => 'BRR',
                'name' => 'Barra Airport',
                'iata_code_name' => 'BRR - Barra Airport',
            ],
            [
                'iata_code' => 'TRE',
                'name' => 'Tiree Airport',
                'iata_code_name' => 'TRE - Tiree Airport',
            ],
            [
                'iata_code' => 'ADX',
                'name' => 'Leuchars Station Airfield',
                'iata_code_name' => 'ADX - Leuchars Station Airfield',
            ],
            [
                'iata_code' => 'LMO',
                'name' => 'RAF Lossiemouth',
                'iata_code_name' => 'LMO - RAF Lossiemouth',
            ],
            [
                'iata_code' => 'CBG',
                'name' => 'Cambridge City Airport',
                'iata_code_name' => 'CBG - Cambridge City Airport',
            ],
            [
                'iata_code' => 'NWI',
                'name' => 'Norwich Airport',
                'iata_code_name' => 'NWI - Norwich Airport',
            ],
            [
                'iata_code' => 'STN',
                'name' => 'London Stansted Airport',
                'iata_code_name' => 'STN - London Stansted Airport',
            ],
            [
                'iata_code' => 'EXT',
                'name' => 'Exeter International Airport',
                'iata_code_name' => 'EXT - Exeter International Airport',
            ],
            [
                'iata_code' => 'OXF',
                'name' => 'London Oxford Airport',
                'iata_code_name' => 'OXF - London Oxford Airport',
            ],
            [
                'iata_code' => 'BEX',
                'name' => 'RAF Benson',
                'iata_code_name' => 'BEX - RAF Benson',
            ],
            [
                'iata_code' => 'LKZ',
                'name' => 'RAF Lakenheath',
                'iata_code_name' => 'LKZ - RAF Lakenheath',
            ],
            [
                'iata_code' => 'MHZ',
                'name' => 'RAF Mildenhall',
                'iata_code_name' => 'MHZ - RAF Mildenhall',
            ],
            [
                'iata_code' => 'FFD',
                'name' => 'RAF Fairford',
                'iata_code_name' => 'FFD - RAF Fairford',
            ],
            [
                'iata_code' => 'BZZ',
                'name' => 'RAF Brize Norton',
                'iata_code_name' => 'BZZ - RAF Brize Norton',
            ],
            [
                'iata_code' => 'ODH',
                'name' => 'RAF Odiham',
                'iata_code_name' => 'ODH - RAF Odiham',
            ],
            [
                'iata_code' => 'NHT',
                'name' => 'RAF Northolt',
                'iata_code_name' => 'NHT - RAF Northolt',
            ],
            [
                'iata_code' => 'QCY',
                'name' => 'RAF Coningsby',
                'iata_code_name' => 'QCY - RAF Coningsby',
            ],
            [
                'iata_code' => 'BEQ',
                'name' => 'RAF Honington',
                'iata_code_name' => 'BEQ - RAF Honington',
            ],
            [
                'iata_code' => 'WTN',
                'name' => 'RAF Waddington',
                'iata_code_name' => 'WTN - RAF Waddington',
            ],
            [
                'iata_code' => 'KNF',
                'name' => 'RAF Marham',
                'iata_code_name' => 'KNF - RAF Marham',
            ],
            [
                'iata_code' => 'MPN',
                'name' => 'Mount Pleasant Airport',
                'iata_code_name' => 'MPN - Mount Pleasant Airport',
            ],
            [
                'iata_code' => 'AMS',
                'name' => 'Amsterdam Airport Schiphol',
                'iata_code_name' => 'AMS - Amsterdam Airport Schiphol',
            ],
            [
                'iata_code' => 'MST',
                'name' => 'Maastricht Aachen Airport',
                'iata_code_name' => 'MST - Maastricht Aachen Airport',
            ],
            [
                'iata_code' => 'EIN',
                'name' => 'Eindhoven Airport',
                'iata_code_name' => 'EIN - Eindhoven Airport',
            ],
            [
                'iata_code' => 'GRQ',
                'name' => 'Groningen Airport Eelde',
                'iata_code_name' => 'GRQ - Groningen Airport Eelde',
            ],
            [
                'iata_code' => 'GLZ',
                'name' => 'Gilze Rijen Air Base',
                'iata_code_name' => 'GLZ - Gilze Rijen Air Base',
            ],
            [
                'iata_code' => 'DHR',
                'name' => 'De Kooy Airfield / Den Helder Naval Air Station',
                'iata_code_name' => 'DHR - De Kooy Airfield / Den Helder Naval Air Station',
            ],
            [
                'iata_code' => 'LEY',
                'name' => 'Lelystad Airport',
                'iata_code_name' => 'LEY - Lelystad Airport',
            ],
            [
                'iata_code' => 'LWR',
                'name' => 'Leeuwarden Air Base',
                'iata_code_name' => 'LWR - Leeuwarden Air Base',
            ],
            [
                'iata_code' => 'RTM',
                'name' => 'Rotterdam The Hague Airport',
                'iata_code_name' => 'RTM - Rotterdam The Hague Airport',
            ],
            [
                'iata_code' => 'ENS',
                'name' => 'Twente Airport',
                'iata_code_name' => 'ENS - Twente Airport',
            ],
            [
                'iata_code' => 'UDE',
                'name' => 'Volkel Air Base',
                'iata_code_name' => 'UDE - Volkel Air Base',
            ],
            [
                'iata_code' => 'WOE',
                'name' => 'Woensdrecht Air Base',
                'iata_code_name' => 'WOE - Woensdrecht Air Base',
            ],
            [
                'iata_code' => 'ORK',
                'name' => 'Cork Airport',
                'iata_code_name' => 'ORK - Cork Airport',
            ],
            [
                'iata_code' => 'CFN',
                'name' => 'Donegal Airport',
                'iata_code_name' => 'CFN - Donegal Airport',
            ],
            [
                'iata_code' => 'DUB',
                'name' => 'Dublin Airport',
                'iata_code_name' => 'DUB - Dublin Airport',
            ],
            [
                'iata_code' => 'NOC',
                'name' => 'Ireland West Knock Airport',
                'iata_code_name' => 'NOC - Ireland West Knock Airport',
            ],
            [
                'iata_code' => 'KIR',
                'name' => 'Kerry Airport',
                'iata_code_name' => 'KIR - Kerry Airport',
            ],
            [
                'iata_code' => 'SNN',
                'name' => 'Shannon Airport',
                'iata_code_name' => 'SNN - Shannon Airport',
            ],
            [
                'iata_code' => 'SXL',
                'name' => 'Sligo Airport',
                'iata_code_name' => 'SXL - Sligo Airport',
            ],
            [
                'iata_code' => 'WAT',
                'name' => 'Waterford Airport',
                'iata_code_name' => 'WAT - Waterford Airport',
            ],
            [
                'iata_code' => 'AAR',
                'name' => 'Aarhus Airport',
                'iata_code_name' => 'AAR - Aarhus Airport',
            ],
            [
                'iata_code' => 'BLL',
                'name' => 'Billund Airport',
                'iata_code_name' => 'BLL - Billund Airport',
            ],
            [
                'iata_code' => 'CPH',
                'name' => 'Copenhagen Kastrup Airport',
                'iata_code_name' => 'CPH - Copenhagen Kastrup Airport',
            ],
            [
                'iata_code' => 'EBJ',
                'name' => 'Esbjerg Airport',
                'iata_code_name' => 'EBJ - Esbjerg Airport',
            ],
            [
                'iata_code' => 'KRP',
                'name' => 'Midtjyllands Airport / Air Base Karup',
                'iata_code_name' => 'KRP - Midtjyllands Airport / Air Base Karup',
            ],
            [
                'iata_code' => 'MRW',
                'name' => 'Lolland Falster Maribo Airport',
                'iata_code_name' => 'MRW - Lolland Falster Maribo Airport',
            ],
            [
                'iata_code' => 'ODE',
                'name' => 'Odense Hans Christian Andersen Airport',
                'iata_code_name' => 'ODE - Odense Hans Christian Andersen Airport',
            ],
            [
                'iata_code' => 'RKE',
                'name' => 'Copenhagen Roskilde Airport',
                'iata_code_name' => 'RKE - Copenhagen Roskilde Airport',
            ],
            [
                'iata_code' => 'RNN',
                'name' => 'Bornholm Airport',
                'iata_code_name' => 'RNN - Bornholm Airport',
            ],
            [
                'iata_code' => 'SGD',
                'name' => 'S酶nderborg Airport',
                'iata_code_name' => 'SGD - S酶nderborg Airport',
            ],
            [
                'iata_code' => 'CNL',
                'name' => 'Sindal Airport',
                'iata_code_name' => 'CNL - Sindal Airport',
            ],
            [
                'iata_code' => 'SKS',
                'name' => 'Skrydstrup Air Base',
                'iata_code_name' => 'SKS - Skrydstrup Air Base',
            ],
            [
                'iata_code' => 'SQW',
                'name' => 'Skive Airport',
                'iata_code_name' => 'SQW - Skive Airport',
            ],
            [
                'iata_code' => 'TED',
                'name' => 'Thisted Airport',
                'iata_code_name' => 'TED - Thisted Airport',
            ],
            [
                'iata_code' => 'FAE',
                'name' => 'V谩gar Airport',
                'iata_code_name' => 'FAE - V谩gar Airport',
            ],
            [
                'iata_code' => 'STA',
                'name' => 'Stauning Vestjylland  Airport',
                'iata_code_name' => 'STA - Stauning Vestjylland  Airport',
            ],
            [
                'iata_code' => 'AAL',
                'name' => 'Aalborg Airport',
                'iata_code_name' => 'AAL - Aalborg Airport',
            ],
            [
                'iata_code' => 'LUX',
                'name' => 'Luxembourg-Findel International Airport',
                'iata_code_name' => 'LUX - Luxembourg-Findel International Airport',
            ],
            [
                'iata_code' => 'AES',
                'name' => '脜lesund Airport, Vigra',
                'iata_code_name' => 'AES - 脜lesund Airport, Vigra',
            ],
            [
                'iata_code' => 'ANX',
                'name' => 'And酶ya Airport, Andenes',
                'iata_code_name' => 'ANX - And酶ya Airport, Andenes',
            ],
            [
                'iata_code' => 'ALF',
                'name' => 'Alta Airport',
                'iata_code_name' => 'ALF - Alta Airport',
            ],
            [
                'iata_code' => 'BNN',
                'name' => 'Br酶nn酶ysund Airport, Br酶nn酶y',
                'iata_code_name' => 'BNN - Br酶nn酶ysund Airport, Br酶nn酶y',
            ],
            [
                'iata_code' => 'BOO',
                'name' => 'Bod酶 Airport',
                'iata_code_name' => 'BOO - Bod酶 Airport',
            ],
            [
                'iata_code' => 'BGO',
                'name' => 'Bergen Airport, Flesland',
                'iata_code_name' => 'BGO - Bergen Airport, Flesland',
            ],
            [
                'iata_code' => 'BJF',
                'name' => 'B氓tsfjord Airport',
                'iata_code_name' => 'BJF - B氓tsfjord Airport',
            ],
            [
                'iata_code' => 'BVG',
                'name' => 'Berlev氓g Airport',
                'iata_code_name' => 'BVG - Berlev氓g Airport',
            ],
            [
                'iata_code' => 'KRS',
                'name' => 'Kristiansand Airport, Kjevik',
                'iata_code_name' => 'KRS - Kristiansand Airport, Kjevik',
            ],
            [
                'iata_code' => 'BDU',
                'name' => 'Bardufoss Airport',
                'iata_code_name' => 'BDU - Bardufoss Airport',
            ],
            [
                'iata_code' => 'EVE',
                'name' => 'Harstad/Narvik Airport, Evenes',
                'iata_code_name' => 'EVE - Harstad/Narvik Airport, Evenes',
            ],
            [
                'iata_code' => 'FRO',
                'name' => 'Flor酶 Airport',
                'iata_code_name' => 'FRO - Flor酶 Airport',
            ],
            [
                'iata_code' => 'OSL',
                'name' => 'Oslo Airport, Gardermoen',
                'iata_code_name' => 'OSL - Oslo Airport, Gardermoen',
            ],
            [
                'iata_code' => 'HAU',
                'name' => 'Haugesund Airport, Karm酶y',
                'iata_code_name' => 'HAU - Haugesund Airport, Karm酶y',
            ],
            [
                'iata_code' => 'HFT',
                'name' => 'Hammerfest Airport',
                'iata_code_name' => 'HFT - Hammerfest Airport',
            ],
            [
                'iata_code' => 'HVG',
                'name' => 'Honningsv氓g Airport, Valan',
                'iata_code_name' => 'HVG - Honningsv氓g Airport, Valan',
            ],
            [
                'iata_code' => 'KSU',
                'name' => 'Kristiansund Airport, Kvernberget',
                'iata_code_name' => 'KSU - Kristiansund Airport, Kvernberget',
            ],
            [
                'iata_code' => 'KKN',
                'name' => 'Kirkenes Airport, H酶ybuktmoen',
                'iata_code_name' => 'KKN - Kirkenes Airport, H酶ybuktmoen',
            ],
            [
                'iata_code' => 'LKN',
                'name' => 'Leknes Airport',
                'iata_code_name' => 'LKN - Leknes Airport',
            ],
            [
                'iata_code' => 'MEH',
                'name' => 'Mehamn Airport',
                'iata_code_name' => 'MEH - Mehamn Airport',
            ],
            [
                'iata_code' => 'MOL',
                'name' => 'Molde Airport, 脜r酶',
                'iata_code_name' => 'MOL - Molde Airport, 脜r酶',
            ],
            [
                'iata_code' => 'MJF',
                'name' => 'Mosj酶en Airport, Kj忙rstad',
                'iata_code_name' => 'MJF - Mosj酶en Airport, Kj忙rstad',
            ],
            [
                'iata_code' => 'LKL',
                'name' => 'Lakselv Airport, Banak',
                'iata_code_name' => 'LKL - Lakselv Airport, Banak',
            ],
            [
                'iata_code' => 'NTB',
                'name' => 'Notodden Airport',
                'iata_code_name' => 'NTB - Notodden Airport',
            ],
            [
                'iata_code' => 'OLA',
                'name' => '脴rland Airport',
                'iata_code_name' => 'OLA - 脴rland Airport',
            ],
            [
                'iata_code' => 'HOV',
                'name' => '脴rsta-Volda Airport, Hovden',
                'iata_code_name' => 'HOV - 脴rsta-Volda Airport, Hovden',
            ],
            [
                'iata_code' => 'MQN',
                'name' => 'Mo i Rana Airport, R酶ssvoll',
                'iata_code_name' => 'MQN - Mo i Rana Airport, R酶ssvoll',
            ],
            [
                'iata_code' => 'RVK',
                'name' => 'R酶rvik Airport, Ryum',
                'iata_code_name' => 'RVK - R酶rvik Airport, Ryum',
            ],
            [
                'iata_code' => 'RRS',
                'name' => 'R酶ros Airport',
                'iata_code_name' => 'RRS - R酶ros Airport',
            ],
            [
                'iata_code' => 'LYR',
                'name' => 'Svalbard Airport, Longyear',
                'iata_code_name' => 'LYR - Svalbard Airport, Longyear',
            ],
            [
                'iata_code' => 'SVJ',
                'name' => 'Svolv忙r Airport, Helle',
                'iata_code_name' => 'SVJ - Svolv忙r Airport, Helle',
            ],
            [
                'iata_code' => 'SKN',
                'name' => 'Stokmarknes Airport, Skagen',
                'iata_code_name' => 'SKN - Stokmarknes Airport, Skagen',
            ],
            [
                'iata_code' => 'SRP',
                'name' => 'Stord Airport, S酶rstokken',
                'iata_code_name' => 'SRP - Stord Airport, S酶rstokken',
            ],
            [
                'iata_code' => 'SOJ',
                'name' => 'S酶rkjosen Airport',
                'iata_code_name' => 'SOJ - S酶rkjosen Airport',
            ],
            [
                'iata_code' => 'VAW',
                'name' => 'Vard酶 Airport, Svartnes',
                'iata_code_name' => 'VAW - Vard酶 Airport, Svartnes',
            ],
            [
                'iata_code' => 'SSJ',
                'name' => 'Sandnessj酶en Airport, Stokka',
                'iata_code_name' => 'SSJ - Sandnessj酶en Airport, Stokka',
            ],
            [
                'iata_code' => 'TOS',
                'name' => 'Troms酶 Airport, Langnes',
                'iata_code_name' => 'TOS - Troms酶 Airport, Langnes',
            ],
            [
                'iata_code' => 'TRF',
                'name' => 'Sandefjord Airport, Torp',
                'iata_code_name' => 'TRF - Sandefjord Airport, Torp',
            ],
            [
                'iata_code' => 'TRD',
                'name' => 'Trondheim Airport, V忙rnes',
                'iata_code_name' => 'TRD - Trondheim Airport, V忙rnes',
            ],
            [
                'iata_code' => 'VDS',
                'name' => 'Vads酶 Airport',
                'iata_code_name' => 'VDS - Vads酶 Airport',
            ],
            [
                'iata_code' => 'SVG',
                'name' => 'Stavanger Airport, Sola',
                'iata_code_name' => 'SVG - Stavanger Airport, Sola',
            ],
            [
                'iata_code' => 'BZG',
                'name' => 'Bydgoszcz Ignacy Jan Paderewski Airport',
                'iata_code_name' => 'BZG - Bydgoszcz Ignacy Jan Paderewski Airport',
            ],
            [
                'iata_code' => 'GDN',
                'name' => 'Gda艅sk Lech Wa艂臋sa Airport',
                'iata_code_name' => 'GDN - Gda艅sk Lech Wa艂臋sa Airport',
            ],
            [
                'iata_code' => 'KRK',
                'name' => 'Krak贸w John Paul II International Airport',
                'iata_code_name' => 'KRK - Krak贸w John Paul II International Airport',
            ],
            [
                'iata_code' => 'KTW',
                'name' => 'Katowice Wojciech Korfanty International Airport',
                'iata_code_name' => 'KTW - Katowice Wojciech Korfanty International Airport',
            ],
            [
                'iata_code' => 'LUZ',
                'name' => 'Lublin Airport',
                'iata_code_name' => 'LUZ - Lublin Airport',
            ],
            [
                'iata_code' => 'LCJ',
                'name' => '艁贸d藕 W艂adys艂aw Reymont Airport',
                'iata_code_name' => 'LCJ - 艁贸d藕 W艂adys艂aw Reymont Airport',
            ],
            [
                'iata_code' => 'WMI',
                'name' => 'Modlin Airport',
                'iata_code_name' => 'WMI - Modlin Airport',
            ],
            [
                'iata_code' => 'POZ',
                'name' => 'Pozna艅-艁awica Airport',
                'iata_code_name' => 'POZ - Pozna艅-艁awica Airport',
            ],
            [
                'iata_code' => 'RDO',
                'name' => 'Warsaw Radom Airport',
                'iata_code_name' => 'RDO - Warsaw Radom Airport',
            ],
            [
                'iata_code' => 'RZE',
                'name' => 'Rzesz贸w-Jasionka Airport',
                'iata_code_name' => 'RZE - Rzesz贸w-Jasionka Airport',
            ],
            [
                'iata_code' => 'SZZ',
                'name' => 'Solidarity Szczecin鈥揋oleni贸w Airport',
                'iata_code_name' => 'SZZ - Solidarity Szczecin鈥揋oleni贸w Airport',
            ],
            [
                'iata_code' => 'SZY',
                'name' => 'Olsztyn-Mazury Airport',
                'iata_code_name' => 'SZY - Olsztyn-Mazury Airport',
            ],
            [
                'iata_code' => 'WAW',
                'name' => 'Warsaw Chopin Airport',
                'iata_code_name' => 'WAW - Warsaw Chopin Airport',
            ],
            [
                'iata_code' => 'WRO',
                'name' => 'Copernicus Wroc艂aw Airport',
                'iata_code_name' => 'WRO - Copernicus Wroc艂aw Airport',
            ],
            [
                'iata_code' => 'IEG',
                'name' => 'Zielona G贸ra-Babimost Airport',
                'iata_code_name' => 'IEG - Zielona G贸ra-Babimost Airport',
            ],
            [
                'iata_code' => 'RNB',
                'name' => 'Ronneby Airport',
                'iata_code_name' => 'RNB - Ronneby Airport',
            ],
            [
                'iata_code' => 'GOT',
                'name' => 'G枚teborg Landvetter Airport',
                'iata_code_name' => 'GOT - G枚teborg Landvetter Airport',
            ],
            [
                'iata_code' => 'JKG',
                'name' => 'J枚nk枚ping Airport',
                'iata_code_name' => 'JKG - J枚nk枚ping Airport',
            ],
            [
                'iata_code' => 'GSE',
                'name' => 'S盲ve Airport',
                'iata_code_name' => 'GSE - S盲ve Airport',
            ],
            [
                'iata_code' => 'KVB',
                'name' => 'Sk枚vde Airport',
                'iata_code_name' => 'KVB - Sk枚vde Airport',
            ],
            [
                'iata_code' => 'THN',
                'name' => 'Trollh盲ttan-V盲nersborg Airport',
                'iata_code_name' => 'THN - Trollh盲ttan-V盲nersborg Airport',
            ],
            [
                'iata_code' => 'KSK',
                'name' => 'Karlskoga Airport',
                'iata_code_name' => 'KSK - Karlskoga Airport',
            ],
            [
                'iata_code' => 'MXX',
                'name' => 'Mora Airport',
                'iata_code_name' => 'MXX - Mora Airport',
            ],
            [
                'iata_code' => 'NYO',
                'name' => 'Stockholm Skavsta Airport',
                'iata_code_name' => 'NYO - Stockholm Skavsta Airport',
            ],
            [
                'iata_code' => 'SCR',
                'name' => 'Scandinavian Mountains Airport',
                'iata_code_name' => 'SCR - Scandinavian Mountains Airport',
            ],
            [
                'iata_code' => 'KID',
                'name' => 'Kristianstad Airport',
                'iata_code_name' => 'KID - Kristianstad Airport',
            ],
            [
                'iata_code' => 'KLR',
                'name' => 'Kalmar Airport',
                'iata_code_name' => 'KLR - Kalmar Airport',
            ],
            [
                'iata_code' => 'MMX',
                'name' => 'Malm枚 Sturup Airport',
                'iata_code_name' => 'MMX - Malm枚 Sturup Airport',
            ],
            [
                'iata_code' => 'HAD',
                'name' => 'Halmstad Airport',
                'iata_code_name' => 'HAD - Halmstad Airport',
            ],
            [
                'iata_code' => 'VXO',
                'name' => 'V盲xj枚 Kronoberg Airport',
                'iata_code_name' => 'VXO - V盲xj枚 Kronoberg Airport',
            ],
            [
                'iata_code' => 'GEV',
                'name' => 'G盲llivare Airport',
                'iata_code_name' => 'GEV - G盲llivare Airport',
            ],
            [
                'iata_code' => 'KRF',
                'name' => 'Kramfors-Sollefte氓 H枚ga Kusten Airport',
                'iata_code_name' => 'KRF - Kramfors-Sollefte氓 H枚ga Kusten Airport',
            ],
            [
                'iata_code' => 'LYC',
                'name' => 'Lycksele Airport',
                'iata_code_name' => 'LYC - Lycksele Airport',
            ],
            [
                'iata_code' => 'SDL',
                'name' => 'Sundsvall-H盲rn枚sand Airport',
                'iata_code_name' => 'SDL - Sundsvall-H盲rn枚sand Airport',
            ],
            [
                'iata_code' => 'OER',
                'name' => '脰rnsk枚ldsvik Airport',
                'iata_code_name' => 'OER - 脰rnsk枚ldsvik Airport',
            ],
            [
                'iata_code' => 'KRN',
                'name' => 'Kiruna Airport',
                'iata_code_name' => 'KRN - Kiruna Airport',
            ],
            [
                'iata_code' => 'SFT',
                'name' => 'Skellefte氓 Airport',
                'iata_code_name' => 'SFT - Skellefte氓 Airport',
            ],
            [
                'iata_code' => 'UME',
                'name' => 'Ume氓 Airport',
                'iata_code_name' => 'UME - Ume氓 Airport',
            ],
            [
                'iata_code' => 'VHM',
                'name' => 'Vilhelmina South Lapland Airport',
                'iata_code_name' => 'VHM - Vilhelmina South Lapland Airport',
            ],
            [
                'iata_code' => 'AJR',
                'name' => 'Arvidsjaur Airport',
                'iata_code_name' => 'AJR - Arvidsjaur Airport',
            ],
            [
                'iata_code' => 'SOO',
                'name' => 'S枚derhamn Airport',
                'iata_code_name' => 'SOO - S枚derhamn Airport',
            ],
            [
                'iata_code' => 'OSD',
                'name' => '脜re 脰stersund Airport',
                'iata_code_name' => 'OSD - 脜re 脰stersund Airport',
            ],
            [
                'iata_code' => 'ORB',
                'name' => '脰rebro Airport',
                'iata_code_name' => 'ORB - 脰rebro Airport',
            ],
            [
                'iata_code' => 'KSD',
                'name' => 'Karlstad Airport',
                'iata_code_name' => 'KSD - Karlstad Airport',
            ],
            [
                'iata_code' => 'VST',
                'name' => 'Stockholm V盲ster氓s Airport',
                'iata_code_name' => 'VST - Stockholm V盲ster氓s Airport',
            ],
            [
                'iata_code' => 'LLA',
                'name' => 'Lule氓 Airport',
                'iata_code_name' => 'LLA - Lule氓 Airport',
            ],
            [
                'iata_code' => 'ARN',
                'name' => 'Stockholm-Arlanda Airport',
                'iata_code_name' => 'ARN - Stockholm-Arlanda Airport',
            ],
            [
                'iata_code' => 'BMA',
                'name' => 'Stockholm-Bromma Airport',
                'iata_code_name' => 'BMA - Stockholm-Bromma Airport',
            ],
            [
                'iata_code' => 'BLE',
                'name' => 'Dala Airport',
                'iata_code_name' => 'BLE - Dala Airport',
            ],
            [
                'iata_code' => 'GVX',
                'name' => 'G盲vle Sandviken Airport',
                'iata_code_name' => 'GVX - G盲vle Sandviken Airport',
            ],
            [
                'iata_code' => 'LPI',
                'name' => 'Link枚ping City Airport',
                'iata_code_name' => 'LPI - Link枚ping City Airport',
            ],
            [
                'iata_code' => 'NRK',
                'name' => 'Norrk枚ping Airport',
                'iata_code_name' => 'NRK - Norrk枚ping Airport',
            ],
            [
                'iata_code' => 'TYF',
                'name' => 'Torsby Airport',
                'iata_code_name' => 'TYF - Torsby Airport',
            ],
            [
                'iata_code' => 'EKT',
                'name' => 'Eskilstuna Airport',
                'iata_code_name' => 'EKT - Eskilstuna Airport',
            ],
            [
                'iata_code' => 'VBY',
                'name' => 'Visby Airport',
                'iata_code_name' => 'VBY - Visby Airport',
            ],
            [
                'iata_code' => 'AGH',
                'name' => '脛ngelholm-Helsingborg Airport',
                'iata_code_name' => 'AGH - 脛ngelholm-Helsingborg Airport',
            ],
            [
                'iata_code' => 'SQO',
                'name' => 'Storuman Airport',
                'iata_code_name' => 'SQO - Storuman Airport',
            ],
            [
                'iata_code' => 'SPM',
                'name' => 'Spangdahlem Air Base',
                'iata_code_name' => 'SPM - Spangdahlem Air Base',
            ],
            [
                'iata_code' => 'RMS',
                'name' => 'Ramstein Air Base',
                'iata_code_name' => 'RMS - Ramstein Air Base',
            ],
            [
                'iata_code' => 'FRZ',
                'name' => 'Fritzlar Army Airfield',
                'iata_code_name' => 'FRZ - Fritzlar Army Airfield',
            ],
            [
                'iata_code' => 'FCN',
                'name' => 'Sea-Airport Cuxhaven/Nordholz / Nordholz Naval Airbase',
                'iata_code_name' => 'FCN - Sea-Airport Cuxhaven/Nordholz / Nordholz Naval Airbase',
            ],
            [
                'iata_code' => 'GKE',
                'name' => 'Geilenkirchen Air Base',
                'iata_code_name' => 'GKE - Geilenkirchen Air Base',
            ],
            [
                'iata_code' => 'RLG',
                'name' => 'Rostock-Laage Airport',
                'iata_code_name' => 'RLG - Rostock-Laage Airport',
            ],
            [
                'iata_code' => 'WBG',
                'name' => 'Schleswig Air Base',
                'iata_code_name' => 'WBG - Schleswig Air Base',
            ],
            [
                'iata_code' => 'WIE',
                'name' => 'Wiesbaden Army Airfield',
                'iata_code_name' => 'WIE - Wiesbaden Army Airfield',
            ],
            [
                'iata_code' => 'IGS',
                'name' => 'Ingolstadt Manching Airport',
                'iata_code_name' => 'IGS - Ingolstadt Manching Airport',
            ],
            [
                'iata_code' => 'LPX',
                'name' => 'Liep膩ja International Airport',
                'iata_code_name' => 'LPX - Liep膩ja International Airport',
            ],
            [
                'iata_code' => 'RIX',
                'name' => 'Riga International Airport',
                'iata_code_name' => 'RIX - Riga International Airport',
            ],
            [
                'iata_code' => 'KUN',
                'name' => 'Kaunas International Airport',
                'iata_code_name' => 'KUN - Kaunas International Airport',
            ],
            [
                'iata_code' => 'PLQ',
                'name' => 'Palanga International Airport',
                'iata_code_name' => 'PLQ - Palanga International Airport',
            ],
            [
                'iata_code' => 'PNV',
                'name' => 'Panev臈啪ys Air Base',
                'iata_code_name' => 'PNV - Panev臈啪ys Air Base',
            ],
            [
                'iata_code' => 'SQQ',
                'name' => '艩iauliai International Airport',
                'iata_code_name' => 'SQQ - 艩iauliai International Airport',
            ],
            [
                'iata_code' => 'VNO',
                'name' => 'Vilnius International Airport',
                'iata_code_name' => 'VNO - Vilnius International Airport',
            ],
            [
                'iata_code' => 'ALJ',
                'name' => 'Alexander Bay Airport',
                'iata_code_name' => 'ALJ - Alexander Bay Airport',
            ],
            [
                'iata_code' => 'AGZ',
                'name' => 'Aggeneys Airport',
                'iata_code_name' => 'AGZ - Aggeneys Airport',
            ],
            [
                'iata_code' => 'BIY',
                'name' => 'Bisho Airport',
                'iata_code_name' => 'BIY - Bisho Airport',
            ],
            [
                'iata_code' => 'BFN',
                'name' => 'Bram Fischer International Airport',
                'iata_code_name' => 'BFN - Bram Fischer International Airport',
            ],
            [
                'iata_code' => 'CPT',
                'name' => 'Cape Town International Airport',
                'iata_code_name' => 'CPT - Cape Town International Airport',
            ],
            [
                'iata_code' => 'ELS',
                'name' => 'King Phalo Airport',
                'iata_code_name' => 'ELS - King Phalo Airport',
            ],
            [
                'iata_code' => 'FCB',
                'name' => 'Ficksburg Sentraoes Airport',
                'iata_code_name' => 'FCB - Ficksburg Sentraoes Airport',
            ],
            [
                'iata_code' => 'GCJ',
                'name' => 'Grand Central Airport',
                'iata_code_name' => 'GCJ - Grand Central Airport',
            ],
            [
                'iata_code' => 'GRJ',
                'name' => 'George Airport',
                'iata_code_name' => 'GRJ - George Airport',
            ],
            [
                'iata_code' => 'QRA',
                'name' => 'Rand Airport',
                'iata_code_name' => 'QRA - Rand Airport',
            ],
            [
                'iata_code' => 'HRS',
                'name' => 'Harrismith Airport',
                'iata_code_name' => 'HRS - Harrismith Airport',
            ],
            [
                'iata_code' => 'KXE',
                'name' => 'P C Pelser Airport',
                'iata_code_name' => 'KXE - P C Pelser Airport',
            ],
            [
                'iata_code' => 'KIM',
                'name' => 'Kimberley Airport',
                'iata_code_name' => 'KIM - Kimberley Airport',
            ],
            [
                'iata_code' => 'MQP',
                'name' => 'Kruger Mpumalanga International Airport',
                'iata_code_name' => 'MQP - Kruger Mpumalanga International Airport',
            ],
            [
                'iata_code' => 'KMH',
                'name' => 'Johan Pienaar Airport',
                'iata_code_name' => 'KMH - Johan Pienaar Airport',
            ],
            [
                'iata_code' => 'KLZ',
                'name' => 'Kleinsee Airport',
                'iata_code_name' => 'KLZ - Kleinsee Airport',
            ],
            [
                'iata_code' => 'HLA',
                'name' => 'Lanseria International Airport',
                'iata_code_name' => 'HLA - Lanseria International Airport',
            ],
            [
                'iata_code' => 'LMR',
                'name' => 'Lime Acres Finsch Mine Airport',
                'iata_code_name' => 'LMR - Lime Acres Finsch Mine Airport',
            ],
            [
                'iata_code' => 'DUR',
                'name' => 'King Shaka International Airport',
                'iata_code_name' => 'DUR - King Shaka International Airport',
            ],
            [
                'iata_code' => 'SDB',
                'name' => 'Langebaanweg Airport',
                'iata_code_name' => 'SDB - Langebaanweg Airport',
            ],
            [
                'iata_code' => 'LAY',
                'name' => 'Ladysmith Airport',
                'iata_code_name' => 'LAY - Ladysmith Airport',
            ],
            [
                'iata_code' => 'AAM',
                'name' => 'Malamala Airport',
                'iata_code_name' => 'AAM - Malamala Airport',
            ],
            [
                'iata_code' => 'MGH',
                'name' => 'Margate Airport',
                'iata_code_name' => 'MGH - Margate Airport',
            ],
            [
                'iata_code' => 'MBD',
                'name' => 'Mmabatho International Airport',
                'iata_code_name' => 'MBD - Mmabatho International Airport',
            ],
            [
                'iata_code' => 'MZQ',
                'name' => 'Mkuze Airport',
                'iata_code_name' => 'MZQ - Mkuze Airport',
            ],
            [
                'iata_code' => 'NCS',
                'name' => 'Newcastle Airport',
                'iata_code_name' => 'NCS - Newcastle Airport',
            ],
            [
                'iata_code' => 'OUH',
                'name' => 'Oudtshoorn Airport',
                'iata_code_name' => 'OUH - Oudtshoorn Airport',
            ],
            [
                'iata_code' => 'JNB',
                'name' => 'O.R. Tambo International Airport',
                'iata_code_name' => 'JNB - O.R. Tambo International Airport',
            ],
            [
                'iata_code' => 'PLZ',
                'name' => 'Chief Dawid Stuurman International Airport',
                'iata_code_name' => 'PLZ - Chief Dawid Stuurman International Airport',
            ],
            [
                'iata_code' => 'PBZ',
                'name' => 'Plettenberg Bay Airport',
                'iata_code_name' => 'PBZ - Plettenberg Bay Airport',
            ],
            [
                'iata_code' => 'PHW',
                'name' => 'Hendrik Van Eck Airport',
                'iata_code_name' => 'PHW - Hendrik Van Eck Airport',
            ],
            [
                'iata_code' => 'JOH',
                'name' => 'Port St Johns Airport',
                'iata_code_name' => 'JOH - Port St Johns Airport',
            ],
            [
                'iata_code' => 'PZB',
                'name' => 'Pietermaritzburg Airport',
                'iata_code_name' => 'PZB - Pietermaritzburg Airport',
            ],
            [
                'iata_code' => 'PTG',
                'name' => 'Polokwane International Airport',
                'iata_code_name' => 'PTG - Polokwane International Airport',
            ],
            [
                'iata_code' => 'PCF',
                'name' => 'Potchefstroom Airport',
                'iata_code_name' => 'PCF - Potchefstroom Airport',
            ],
            [
                'iata_code' => 'UTW',
                'name' => 'Queenstown Airport',
                'iata_code_name' => 'UTW - Queenstown Airport',
            ],
            [
                'iata_code' => 'RCB',
                'name' => 'Richards Bay Airport',
                'iata_code_name' => 'RCB - Richards Bay Airport',
            ],
            [
                'iata_code' => 'ROD',
                'name' => 'Robertson Airport',
                'iata_code_name' => 'ROD - Robertson Airport',
            ],
            [
                'iata_code' => 'SBU',
                'name' => 'Springbok Airport',
                'iata_code_name' => 'SBU - Springbok Airport',
            ],
            [
                'iata_code' => 'ZEC',
                'name' => 'Secunda Airport',
                'iata_code_name' => 'ZEC - Secunda Airport',
            ],
            [
                'iata_code' => 'SIS',
                'name' => 'Sishen Airport',
                'iata_code_name' => 'SIS - Sishen Airport',
            ],
            [
                'iata_code' => 'SZK',
                'name' => 'Skukuza Airport',
                'iata_code_name' => 'SZK - Skukuza Airport',
            ],
            [
                'iata_code' => 'LTA',
                'name' => 'Tzaneen Airport',
                'iata_code_name' => 'LTA - Tzaneen Airport',
            ],
            [
                'iata_code' => 'ULD',
                'name' => 'Prince Mangosuthu Buthelezi Airport',
                'iata_code_name' => 'ULD - Prince Mangosuthu Buthelezi Airport',
            ],
            [
                'iata_code' => 'UTN',
                'name' => 'Pierre Van Ryneveld Airport',
                'iata_code_name' => 'UTN - Pierre Van Ryneveld Airport',
            ],
            [
                'iata_code' => 'UTT',
                'name' => 'K. D. Matanzima Airport',
                'iata_code_name' => 'UTT - K. D. Matanzima Airport',
            ],
            [
                'iata_code' => 'VRU',
                'name' => 'Vryburg Airport',
                'iata_code_name' => 'VRU - Vryburg Airport',
            ],
            [
                'iata_code' => 'VIR',
                'name' => 'Virginia Airport',
                'iata_code_name' => 'VIR - Virginia Airport',
            ],
            [
                'iata_code' => 'VRE',
                'name' => 'Vredendal Airport',
                'iata_code_name' => 'VRE - Vredendal Airport',
            ],
            [
                'iata_code' => 'PRY',
                'name' => 'Wonderboom Airport',
                'iata_code_name' => 'PRY - Wonderboom Airport',
            ],
            [
                'iata_code' => 'WKF',
                'name' => 'Waterkloof Air Force Base',
                'iata_code_name' => 'WKF - Waterkloof Air Force Base',
            ],
            [
                'iata_code' => 'FRW',
                'name' => 'P G Matante Intl',
                'iata_code_name' => 'FRW - P G Matante Intl',
            ],
            [
                'iata_code' => 'JWA',
                'name' => 'Jwaneng Airport',
                'iata_code_name' => 'JWA - Jwaneng Airport',
            ],
            [
                'iata_code' => 'BBK',
                'name' => 'Kasane Airport',
                'iata_code_name' => 'BBK - Kasane Airport',
            ],
            [
                'iata_code' => 'MUB',
                'name' => 'Maun Airport',
                'iata_code_name' => 'MUB - Maun Airport',
            ],
            [
                'iata_code' => 'GBE',
                'name' => 'Sir Seretse Khama International Airport',
                'iata_code_name' => 'GBE - Sir Seretse Khama International Airport',
            ],
            [
                'iata_code' => 'SXN',
                'name' => 'Sua Pan Airport',
                'iata_code_name' => 'SXN - Sua Pan Airport',
            ],
            [
                'iata_code' => 'PKW',
                'name' => 'Selebi Phikwe Airport',
                'iata_code_name' => 'PKW - Selebi Phikwe Airport',
            ],
            [
                'iata_code' => 'BZV',
                'name' => 'Maya-Maya Airport',
                'iata_code_name' => 'BZV - Maya-Maya Airport',
            ],
            [
                'iata_code' => 'OLL',
                'name' => 'Oyo Ollombo Airport',
                'iata_code_name' => 'OLL - Oyo Ollombo Airport',
            ],
            [
                'iata_code' => 'FTX',
                'name' => 'Owando Airport',
                'iata_code_name' => 'FTX - Owando Airport',
            ],
            [
                'iata_code' => 'OUE',
                'name' => 'Ouesso Airport',
                'iata_code_name' => 'OUE - Ouesso Airport',
            ],
            [
                'iata_code' => 'DIS',
                'name' => 'Ngot Nzoungou Airport',
                'iata_code_name' => 'DIS - Ngot Nzoungou Airport',
            ],
            [
                'iata_code' => 'PNR',
                'name' => 'Antonio Agostinho-Neto International Airport',
                'iata_code_name' => 'PNR - Antonio Agostinho-Neto International Airport',
            ],
            [
                'iata_code' => 'MTS',
                'name' => 'Matsapha Airport',
                'iata_code_name' => 'MTS - Matsapha Airport',
            ],
            [
                'iata_code' => 'SHO',
                'name' => 'King Mswati III International Airport',
                'iata_code_name' => 'SHO - King Mswati III International Airport',
            ],
            [
                'iata_code' => 'BGF',
                'name' => 'Bangui M\'Poko International Airport',
                'iata_code_name' => 'BGF - Bangui M\'Poko International Airport',
            ],
            [
                'iata_code' => 'BBT',
                'name' => 'Berb茅rati Airport',
                'iata_code_name' => 'BBT - Berb茅rati Airport',
            ],
            [
                'iata_code' => 'BSG',
                'name' => 'Bata Airport',
                'iata_code_name' => 'BSG - Bata Airport',
            ],
            [
                'iata_code' => 'SSG',
                'name' => 'Malabo Airport',
                'iata_code_name' => 'SSG - Malabo Airport',
            ],
            [
                'iata_code' => 'ASI',
                'name' => 'RAF Ascension Island',
                'iata_code_name' => 'ASI - RAF Ascension Island',
            ],
            [
                'iata_code' => 'MRU',
                'name' => 'Sir Seewoosagur Ramgoolam International Airport',
                'iata_code_name' => 'MRU - Sir Seewoosagur Ramgoolam International Airport',
            ],
            [
                'iata_code' => 'RRG',
                'name' => 'Sir Charles Gaetan Duval Airport',
                'iata_code_name' => 'RRG - Sir Charles Gaetan Duval Airport',
            ],
            [
                'iata_code' => 'NKW',
                'name' => 'Diego Garcia Naval Support Facility',
                'iata_code_name' => 'NKW - Diego Garcia Naval Support Facility',
            ],
            [
                'iata_code' => 'TKC',
                'name' => 'Tiko Airport',
                'iata_code_name' => 'TKC - Tiko Airport',
            ],
            [
                'iata_code' => 'DLA',
                'name' => 'Douala International Airport',
                'iata_code_name' => 'DLA - Douala International Airport',
            ],
            [
                'iata_code' => 'MVR',
                'name' => 'Salak Airport',
                'iata_code_name' => 'MVR - Salak Airport',
            ],
            [
                'iata_code' => 'FOM',
                'name' => 'Foumban Nkounja Airport',
                'iata_code_name' => 'FOM - Foumban Nkounja Airport',
            ],
            [
                'iata_code' => 'NGE',
                'name' => 'N\'Gaound茅r茅 Airport',
                'iata_code_name' => 'NGE - N\'Gaound茅r茅 Airport',
            ],
            [
                'iata_code' => 'GOU',
                'name' => 'Garoua International Airport',
                'iata_code_name' => 'GOU - Garoua International Airport',
            ],
            [
                'iata_code' => 'BFX',
                'name' => 'Bafoussam Airport',
                'iata_code_name' => 'BFX - Bafoussam Airport',
            ],
            [
                'iata_code' => 'BPC',
                'name' => 'Bamenda Airport',
                'iata_code_name' => 'BPC - Bamenda Airport',
            ],
            [
                'iata_code' => 'YAO',
                'name' => 'Yaound茅 Airport',
                'iata_code_name' => 'YAO - Yaound茅 Airport',
            ],
            [
                'iata_code' => 'NSI',
                'name' => 'Yaound茅 Nsimalen International Airport',
                'iata_code_name' => 'NSI - Yaound茅 Nsimalen International Airport',
            ],
            [
                'iata_code' => 'CGJ',
                'name' => 'Kasompe Airport',
                'iata_code_name' => 'CGJ - Kasompe Airport',
            ],
            [
                'iata_code' => 'LVI',
                'name' => 'Harry Mwanga Nkumbula International Airport',
                'iata_code_name' => 'LVI - Harry Mwanga Nkumbula International Airport',
            ],
            [
                'iata_code' => 'LUN',
                'name' => 'Kenneth Kaunda International Airport',
                'iata_code_name' => 'LUN - Kenneth Kaunda International Airport',
            ],
            [
                'iata_code' => 'MFU',
                'name' => 'Mfuwe Airport',
                'iata_code_name' => 'MFU - Mfuwe Airport',
            ],
            [
                'iata_code' => 'MNR',
                'name' => 'Mongu Airport',
                'iata_code_name' => 'MNR - Mongu Airport',
            ],
            [
                'iata_code' => 'NLA',
                'name' => 'Simon Mwansa Kapwepwe International Airport',
                'iata_code_name' => 'NLA - Simon Mwansa Kapwepwe International Airport',
            ],
            [
                'iata_code' => 'KIW',
                'name' => 'Southdowns Airport',
                'iata_code_name' => 'KIW - Southdowns Airport',
            ],
            [
                'iata_code' => 'HAH',
                'name' => 'Prince Said Ibrahim International Airport',
                'iata_code_name' => 'HAH - Prince Said Ibrahim International Airport',
            ],
            [
                'iata_code' => 'NWA',
                'name' => 'Moh茅li Bandar Es Eslam Airport',
                'iata_code_name' => 'NWA - Moh茅li Bandar Es Eslam Airport',
            ],
            [
                'iata_code' => 'AJN',
                'name' => 'Ouani Airport',
                'iata_code_name' => 'AJN - Ouani Airport',
            ],
            [
                'iata_code' => 'DZA',
                'name' => 'Dzaoudzi Pamandzi International Airport',
                'iata_code_name' => 'DZA - Dzaoudzi Pamandzi International Airport',
            ],
            [
                'iata_code' => 'RUN',
                'name' => 'Roland Garros Airport',
                'iata_code_name' => 'RUN - Roland Garros Airport',
            ],
            [
                'iata_code' => 'ZSE',
                'name' => 'Pierrefonds Airport',
                'iata_code_name' => 'ZSE - Pierrefonds Airport',
            ],
            [
                'iata_code' => 'TNR',
                'name' => 'Ivato Airport',
                'iata_code_name' => 'TNR - Ivato Airport',
            ],
            [
                'iata_code' => 'ZVA',
                'name' => 'Miandrivazo Airport',
                'iata_code_name' => 'ZVA - Miandrivazo Airport',
            ],
            [
                'iata_code' => 'SMS',
                'name' => 'Sainte Marie Airport',
                'iata_code_name' => 'SMS - Sainte Marie Airport',
            ],
            [
                'iata_code' => 'TMM',
                'name' => 'Toamasina Ambalamanasy Airport',
                'iata_code_name' => 'TMM - Toamasina Ambalamanasy Airport',
            ],
            [
                'iata_code' => 'MOQ',
                'name' => 'Morondava Airport',
                'iata_code_name' => 'MOQ - Morondava Airport',
            ],
            [
                'iata_code' => 'DIE',
                'name' => 'Arrachart Airport',
                'iata_code_name' => 'DIE - Arrachart Airport',
            ],
            [
                'iata_code' => 'WMR',
                'name' => 'Mananara Nord Airport',
                'iata_code_name' => 'WMR - Mananara Nord Airport',
            ],
            [
                'iata_code' => 'ZWA',
                'name' => 'Andapa Airport',
                'iata_code_name' => 'ZWA - Andapa Airport',
            ],
            [
                'iata_code' => 'ANM',
                'name' => 'Antsirabe Airport',
                'iata_code_name' => 'ANM - Antsirabe Airport',
            ],
            [
                'iata_code' => 'HVA',
                'name' => 'Analalava Airport',
                'iata_code_name' => 'HVA - Analalava Airport',
            ],
            [
                'iata_code' => 'MJN',
                'name' => 'Amborovy Airport',
                'iata_code_name' => 'MJN - Amborovy Airport',
            ],
            [
                'iata_code' => 'NOS',
                'name' => 'Fascene Airport',
                'iata_code_name' => 'NOS - Fascene Airport',
            ],
            [
                'iata_code' => 'BPY',
                'name' => 'Besalampy Airport',
                'iata_code_name' => 'BPY - Besalampy Airport',
            ],
            [
                'iata_code' => 'WMN',
                'name' => 'Maroantsetra Airport',
                'iata_code_name' => 'WMN - Maroantsetra Airport',
            ],
            [
                'iata_code' => 'SVB',
                'name' => 'Sambava Airport',
                'iata_code_name' => 'SVB - Sambava Airport',
            ],
            [
                'iata_code' => 'VOH',
                'name' => 'Vohemar Airport',
                'iata_code_name' => 'VOH - Vohemar Airport',
            ],
            [
                'iata_code' => 'WAI',
                'name' => 'Ambalabe Airport',
                'iata_code_name' => 'WAI - Ambalabe Airport',
            ],
            [
                'iata_code' => 'FTU',
                'name' => 'T么lanaro Airport',
                'iata_code_name' => 'FTU - T么lanaro Airport',
            ],
            [
                'iata_code' => 'WFI',
                'name' => 'Fianarantsoa Airport',
                'iata_code_name' => 'WFI - Fianarantsoa Airport',
            ],
            [
                'iata_code' => 'WVK',
                'name' => 'Manakara Airport',
                'iata_code_name' => 'WVK - Manakara Airport',
            ],
            [
                'iata_code' => 'MNJ',
                'name' => 'Mananjary Airport',
                'iata_code_name' => 'MNJ - Mananjary Airport',
            ],
            [
                'iata_code' => 'MXM',
                'name' => 'Morombe Airport',
                'iata_code_name' => 'MXM - Morombe Airport',
            ],
            [
                'iata_code' => 'TLE',
                'name' => 'Toliara Airport',
                'iata_code_name' => 'TLE - Toliara Airport',
            ],
            [
                'iata_code' => 'SSY',
                'name' => 'Mbanza Congo Airport',
                'iata_code_name' => 'SSY - Mbanza Congo Airport',
            ],
            [
                'iata_code' => 'BUG',
                'name' => 'Benguela Airport',
                'iata_code_name' => 'BUG - Benguela Airport',
            ],
            [
                'iata_code' => 'NBJ',
                'name' => 'Dr. Antonio Agostinho Neto International Airport',
                'iata_code_name' => 'NBJ - Dr. Antonio Agostinho Neto International Airport',
            ],
            [
                'iata_code' => 'CAB',
                'name' => 'Cabinda Airport',
                'iata_code_name' => 'CAB - Cabinda Airport',
            ],
            [
                'iata_code' => 'CBT',
                'name' => 'Catumbela Airport',
                'iata_code_name' => 'CBT - Catumbela Airport',
            ],
            [
                'iata_code' => 'DUE',
                'name' => 'Dundo Airport',
                'iata_code_name' => 'DUE - Dundo Airport',
            ],
            [
                'iata_code' => 'VPE',
                'name' => 'Ngjiva Pereira Airport',
                'iata_code_name' => 'VPE - Ngjiva Pereira Airport',
            ],
            [
                'iata_code' => 'NOV',
                'name' => 'Albano Machado Airport',
                'iata_code_name' => 'NOV - Albano Machado Airport',
            ],
            [
                'iata_code' => 'SVP',
                'name' => 'Kuito Airport',
                'iata_code_name' => 'SVP - Kuito Airport',
            ],
            [
                'iata_code' => 'LAD',
                'name' => 'Quatro de Fevereiro International Airport',
                'iata_code_name' => 'LAD - Quatro de Fevereiro International Airport',
            ],
            [
                'iata_code' => 'MEG',
                'name' => 'Malanje Airport',
                'iata_code_name' => 'MEG - Malanje Airport',
            ],
            [
                'iata_code' => 'SPP',
                'name' => 'Menongue Airport',
                'iata_code_name' => 'SPP - Menongue Airport',
            ],
            [
                'iata_code' => 'MSZ',
                'name' => 'Welwitschia Mirabilis International Airport',
                'iata_code_name' => 'MSZ - Welwitschia Mirabilis International Airport',
            ],
            [
                'iata_code' => 'GXG',
                'name' => 'Negage Airport',
                'iata_code_name' => 'GXG - Negage Airport',
            ],
            [
                'iata_code' => 'PBN',
                'name' => 'Porto Amboim Airport',
                'iata_code_name' => 'PBN - Porto Amboim Airport',
            ],
            [
                'iata_code' => 'VHC',
                'name' => 'Saurimo Airport',
                'iata_code_name' => 'VHC - Saurimo Airport',
            ],
            [
                'iata_code' => 'SZA',
                'name' => 'Soyo Airport',
                'iata_code_name' => 'SZA - Soyo Airport',
            ],
            [
                'iata_code' => 'NDD',
                'name' => 'Sumbe Airport',
                'iata_code_name' => 'NDD - Sumbe Airport',
            ],
            [
                'iata_code' => 'SDD',
                'name' => 'Lubango Airport',
                'iata_code_name' => 'SDD - Lubango Airport',
            ],
            [
                'iata_code' => 'LUO',
                'name' => 'Luena Airport',
                'iata_code_name' => 'LUO - Luena Airport',
            ],
            [
                'iata_code' => 'UGO',
                'name' => 'Uige Airport',
                'iata_code_name' => 'UGO - Uige Airport',
            ],
            [
                'iata_code' => 'XGN',
                'name' => 'Xangongo Airport',
                'iata_code_name' => 'XGN - Xangongo Airport',
            ],
            [
                'iata_code' => 'KOU',
                'name' => 'Koulamoutou Mabimbi Airport',
                'iata_code_name' => 'KOU - Koulamoutou Mabimbi Airport',
            ],
            [
                'iata_code' => 'MJL',
                'name' => 'Mouilla Ville Airport',
                'iata_code_name' => 'MJL - Mouilla Ville Airport',
            ],
            [
                'iata_code' => 'OYE',
                'name' => 'Oyem Airport',
                'iata_code_name' => 'OYE - Oyem Airport',
            ],
            [
                'iata_code' => 'OKN',
                'name' => 'Okondja Airport',
                'iata_code_name' => 'OKN - Okondja Airport',
            ],
            [
                'iata_code' => 'LBQ',
                'name' => 'Lambarene Airport',
                'iata_code_name' => 'LBQ - Lambarene Airport',
            ],
            [
                'iata_code' => 'BMM',
                'name' => 'Bitam Airport',
                'iata_code_name' => 'BMM - Bitam Airport',
            ],
            [
                'iata_code' => 'POG',
                'name' => 'Port Gentil Airport',
                'iata_code_name' => 'POG - Port Gentil Airport',
            ],
            [
                'iata_code' => 'OMB',
                'name' => 'Omboue Hospital Airport',
                'iata_code_name' => 'OMB - Omboue Hospital Airport',
            ],
            [
                'iata_code' => 'MKU',
                'name' => 'Makokou Airport',
                'iata_code_name' => 'MKU - Makokou Airport',
            ],
            [
                'iata_code' => 'LBV',
                'name' => 'Libreville Leon M\'ba International Airport',
                'iata_code_name' => 'LBV - Libreville Leon M\'ba International Airport',
            ],
            [
                'iata_code' => 'MVB',
                'name' => 'M\'Vengue El Hadj Omar Bongo Ondimba International Airport',
                'iata_code_name' => 'MVB - M\'Vengue El Hadj Omar Bongo Ondimba International Airport',
            ],
            [
                'iata_code' => 'PCP',
                'name' => 'Principe Airport',
                'iata_code_name' => 'PCP - Principe Airport',
            ],
            [
                'iata_code' => 'TMS',
                'name' => 'S茫o Tom茅 International Airport',
                'iata_code_name' => 'TMS - S茫o Tom茅 International Airport',
            ],
            [
                'iata_code' => 'BEW',
                'name' => 'Beira Airport',
                'iata_code_name' => 'BEW - Beira Airport',
            ],
            [
                'iata_code' => 'VPY',
                'name' => 'Chimoio Airport',
                'iata_code_name' => 'VPY - Chimoio Airport',
            ],
            [
                'iata_code' => 'INH',
                'name' => 'Inhambane Airport',
                'iata_code_name' => 'INH - Inhambane Airport',
            ],
            [
                'iata_code' => 'VXC',
                'name' => 'Lichinga Airport',
                'iata_code_name' => 'VXC - Lichinga Airport',
            ],
            [
                'iata_code' => 'MPM',
                'name' => 'Maputo Airport',
                'iata_code_name' => 'MPM - Maputo Airport',
            ],
            [
                'iata_code' => 'MUD',
                'name' => 'Mueda Airport',
                'iata_code_name' => 'MUD - Mueda Airport',
            ],
            [
                'iata_code' => 'MZB',
                'name' => 'Moc铆mboa da Praia Airport',
                'iata_code_name' => 'MZB - Moc铆mboa da Praia Airport',
            ],
            [
                'iata_code' => 'APL',
                'name' => 'Nampula Airport',
                'iata_code_name' => 'APL - Nampula Airport',
            ],
            [
                'iata_code' => 'POL',
                'name' => 'Pemba Airport',
                'iata_code_name' => 'POL - Pemba Airport',
            ],
            [
                'iata_code' => 'UEL',
                'name' => 'Quelimane Airport',
                'iata_code_name' => 'UEL - Quelimane Airport',
            ],
            [
                'iata_code' => 'TET',
                'name' => 'Chingozi Airport',
                'iata_code_name' => 'TET - Chingozi Airport',
            ],
            [
                'iata_code' => 'VNX',
                'name' => 'Vilankulo Airport',
                'iata_code_name' => 'VNX - Vilankulo Airport',
            ],
            [
                'iata_code' => 'SEZ',
                'name' => 'Seychelles International Airport',
                'iata_code_name' => 'SEZ - Seychelles International Airport',
            ],
            [
                'iata_code' => 'PRI',
                'name' => 'Praslin Island Airport',
                'iata_code_name' => 'PRI - Praslin Island Airport',
            ],
            [
                'iata_code' => 'AEH',
                'name' => 'Abeche Airport',
                'iata_code_name' => 'AEH - Abeche Airport',
            ],
            [
                'iata_code' => 'MQQ',
                'name' => 'Moundou Airport',
                'iata_code_name' => 'MQQ - Moundou Airport',
            ],
            [
                'iata_code' => 'NDJ',
                'name' => 'N\'Djamena International Airport',
                'iata_code_name' => 'NDJ - N\'Djamena International Airport',
            ],
            [
                'iata_code' => 'FYT',
                'name' => 'Faya-Largeau Airport',
                'iata_code_name' => 'FYT - Faya-Largeau Airport',
            ],
            [
                'iata_code' => 'BUQ',
                'name' => 'Joshua Mqabuko Nkomo International Airport',
                'iata_code_name' => 'BUQ - Joshua Mqabuko Nkomo International Airport',
            ],
            [
                'iata_code' => 'BFO',
                'name' => 'Buffalo Range Airport',
                'iata_code_name' => 'BFO - Buffalo Range Airport',
            ],
            [
                'iata_code' => 'VFA',
                'name' => 'Victoria Falls International Airport',
                'iata_code_name' => 'VFA - Victoria Falls International Airport',
            ],
            [
                'iata_code' => 'HRE',
                'name' => 'Robert Gabriel Mugabe International Airport',
                'iata_code_name' => 'HRE - Robert Gabriel Mugabe International Airport',
            ],
            [
                'iata_code' => 'KAB',
                'name' => 'Kariba International Airport',
                'iata_code_name' => 'KAB - Kariba International Airport',
            ],
            [
                'iata_code' => 'MVZ',
                'name' => 'Masvingo International Airport',
                'iata_code_name' => 'MVZ - Masvingo International Airport',
            ],
            [
                'iata_code' => 'GWE',
                'name' => 'Gweru - Thornhill Air Base',
                'iata_code_name' => 'GWE - Gweru - Thornhill Air Base',
            ],
            [
                'iata_code' => 'HWN',
                'name' => 'Hwange National Park Airport',
                'iata_code_name' => 'HWN - Hwange National Park Airport',
            ],
            [
                'iata_code' => 'BLZ',
                'name' => 'Chileka International Airport',
                'iata_code_name' => 'BLZ - Chileka International Airport',
            ],
            [
                'iata_code' => 'DWA',
                'name' => 'Dwangwa Airport',
                'iata_code_name' => 'DWA - Dwangwa Airport',
            ],
            [
                'iata_code' => 'KGJ',
                'name' => 'Karonga Airport',
                'iata_code_name' => 'KGJ - Karonga Airport',
            ],
            [
                'iata_code' => 'LLW',
                'name' => 'Kamuzu International Airport',
                'iata_code_name' => 'LLW - Kamuzu International Airport',
            ],
            [
                'iata_code' => 'ZZU',
                'name' => 'Mzuzu Airport',
                'iata_code_name' => 'ZZU - Mzuzu Airport',
            ],
            [
                'iata_code' => 'MSU',
                'name' => 'Moshoeshoe I International Airport',
                'iata_code_name' => 'MSU - Moshoeshoe I International Airport',
            ],
            [
                'iata_code' => 'ADI',
                'name' => 'Arandis Airport',
                'iata_code_name' => 'ADI - Arandis Airport',
            ],
            [
                'iata_code' => 'GFY',
                'name' => 'Grootfontein Airport',
                'iata_code_name' => 'GFY - Grootfontein Airport',
            ],
            [
                'iata_code' => 'MPA',
                'name' => 'Katima Mulilo Airport',
                'iata_code_name' => 'MPA - Katima Mulilo Airport',
            ],
            [
                'iata_code' => 'KMP',
                'name' => 'Keetmanshoop Airport',
                'iata_code_name' => 'KMP - Keetmanshoop Airport',
            ],
            [
                'iata_code' => 'LUD',
                'name' => 'Luderitz Airport',
                'iata_code_name' => 'LUD - Luderitz Airport',
            ],
            [
                'iata_code' => 'OND',
                'name' => 'Ondangwa Airport',
                'iata_code_name' => 'OND - Ondangwa Airport',
            ],
            [
                'iata_code' => 'OMD',
                'name' => 'Oranjemund Airport',
                'iata_code_name' => 'OMD - Oranjemund Airport',
            ],
            [
                'iata_code' => 'NDU',
                'name' => 'Rundu Airport',
                'iata_code_name' => 'NDU - Rundu Airport',
            ],
            [
                'iata_code' => 'TSB',
                'name' => 'Tsumeb Airport',
                'iata_code_name' => 'TSB - Tsumeb Airport',
            ],
            [
                'iata_code' => 'WVB',
                'name' => 'Walvis Bay Airport',
                'iata_code_name' => 'WVB - Walvis Bay Airport',
            ],
            [
                'iata_code' => 'ERS',
                'name' => 'Eros Airport',
                'iata_code_name' => 'ERS - Eros Airport',
            ],
            [
                'iata_code' => 'WDH',
                'name' => 'Hosea Kutako International Airport',
                'iata_code_name' => 'WDH - Hosea Kutako International Airport',
            ],
            [
                'iata_code' => 'FIH',
                'name' => 'Ndjili International Airport',
                'iata_code_name' => 'FIH - Ndjili International Airport',
            ],
            [
                'iata_code' => 'NLO',
                'name' => 'Ndolo Airport',
                'iata_code_name' => 'NLO - Ndolo Airport',
            ],
            [
                'iata_code' => 'FDU',
                'name' => 'Bandundu Airport',
                'iata_code_name' => 'FDU - Bandundu Airport',
            ],
            [
                'iata_code' => 'KKW',
                'name' => 'Kikwit Airport',
                'iata_code_name' => 'KKW - Kikwit Airport',
            ],
            [
                'iata_code' => 'MDK',
                'name' => 'Mbandaka Airport',
                'iata_code_name' => 'MDK - Mbandaka Airport',
            ],
            [
                'iata_code' => 'BDT',
                'name' => 'Gbadolite Airport',
                'iata_code_name' => 'BDT - Gbadolite Airport',
            ],
            [
                'iata_code' => 'GMA',
                'name' => 'Gemena Airport',
                'iata_code_name' => 'GMA - Gemena Airport',
            ],
            [
                'iata_code' => 'LIQ',
                'name' => 'Lisala Airport',
                'iata_code_name' => 'LIQ - Lisala Airport',
            ],
            [
                'iata_code' => 'FKI',
                'name' => 'Bangoka International Airport',
                'iata_code_name' => 'FKI - Bangoka International Airport',
            ],
            [
                'iata_code' => 'IRP',
                'name' => 'Matari Airport',
                'iata_code_name' => 'IRP - Matari Airport',
            ],
            [
                'iata_code' => 'BUX',
                'name' => 'Bunia Airport',
                'iata_code_name' => 'BUX - Bunia Airport',
            ],
            [
                'iata_code' => 'BZU',
                'name' => 'Buta Zega Airport',
                'iata_code_name' => 'BZU - Buta Zega Airport',
            ],
            [
                'iata_code' => 'BKY',
                'name' => 'Bukavu Kavumu Airport',
                'iata_code_name' => 'BKY - Bukavu Kavumu Airport',
            ],
            [
                'iata_code' => 'GOM',
                'name' => 'Goma International Airport',
                'iata_code_name' => 'GOM - Goma International Airport',
            ],
            [
                'iata_code' => 'KND',
                'name' => 'Kindu Airport',
                'iata_code_name' => 'KND - Kindu Airport',
            ],
            [
                'iata_code' => 'FBM',
                'name' => 'Lubumbashi International Airport',
                'iata_code_name' => 'FBM - Lubumbashi International Airport',
            ],
            [
                'iata_code' => 'KWZ',
                'name' => 'Kolwezi Airport',
                'iata_code_name' => 'KWZ - Kolwezi Airport',
            ],
            [
                'iata_code' => 'FMI',
                'name' => 'Kalemie Airport',
                'iata_code_name' => 'FMI - Kalemie Airport',
            ],
            [
                'iata_code' => 'KGA',
                'name' => 'Kananga Airport',
                'iata_code_name' => 'KGA - Kananga Airport',
            ],
            [
                'iata_code' => 'MJM',
                'name' => 'Mbuji Mayi Airport',
                'iata_code_name' => 'MJM - Mbuji Mayi Airport',
            ],
            [
                'iata_code' => 'BKO',
                'name' => 'Modibo Keita International Airport',
                'iata_code_name' => 'BKO - Modibo Keita International Airport',
            ],
            [
                'iata_code' => 'GAQ',
                'name' => 'Gao Airport',
                'iata_code_name' => 'GAQ - Gao Airport',
            ],
            [
                'iata_code' => 'KYS',
                'name' => 'Kayes Dag Dag Airport',
                'iata_code_name' => 'KYS - Kayes Dag Dag Airport',
            ],
            [
                'iata_code' => 'MZI',
                'name' => 'Mopti Ambod茅djo International Airport',
                'iata_code_name' => 'MZI - Mopti Ambod茅djo International Airport',
            ],
            [
                'iata_code' => 'TOM',
                'name' => 'Timbuktu Airport',
                'iata_code_name' => 'TOM - Timbuktu Airport',
            ],
            [
                'iata_code' => 'BJL',
                'name' => 'Banjul International Airport',
                'iata_code_name' => 'BJL - Banjul International Airport',
            ],
            [
                'iata_code' => 'FUE',
                'name' => 'Fuerteventura Airport',
                'iata_code_name' => 'FUE - Fuerteventura Airport',
            ],
            [
                'iata_code' => 'VDE',
                'name' => 'El Hierro Airport',
                'iata_code_name' => 'VDE - El Hierro Airport',
            ],
            [
                'iata_code' => 'SPC',
                'name' => 'La Palma Airport',
                'iata_code_name' => 'SPC - La Palma Airport',
            ],
            [
                'iata_code' => 'LPA',
                'name' => 'Gran Canaria Airport',
                'iata_code_name' => 'LPA - Gran Canaria Airport',
            ],
            [
                'iata_code' => 'ACE',
                'name' => 'C茅sar Manrique-Lanzarote Airport',
                'iata_code_name' => 'ACE - C茅sar Manrique-Lanzarote Airport',
            ],
            [
                'iata_code' => 'TFS',
                'name' => 'Tenerife Sur Airport',
                'iata_code_name' => 'TFS - Tenerife Sur Airport',
            ],
            [
                'iata_code' => 'TFN',
                'name' => 'Tenerife Norte-Ciudad de La Laguna Airport',
                'iata_code_name' => 'TFN - Tenerife Norte-Ciudad de La Laguna Airport',
            ],
            [
                'iata_code' => 'MLN',
                'name' => 'Melilla Airport',
                'iata_code_name' => 'MLN - Melilla Airport',
            ],
            [
                'iata_code' => 'KBS',
                'name' => 'Bo Airport',
                'iata_code_name' => 'KBS - Bo Airport',
            ],
            [
                'iata_code' => 'KEN',
                'name' => 'Kenema Airport',
                'iata_code_name' => 'KEN - Kenema Airport',
            ],
            [
                'iata_code' => 'FNA',
                'name' => 'Lungi International Airport',
                'iata_code_name' => 'FNA - Lungi International Airport',
            ],
            [
                'iata_code' => 'WYE',
                'name' => 'Yengema Airport',
                'iata_code_name' => 'WYE - Yengema Airport',
            ],
            [
                'iata_code' => 'OXB',
                'name' => 'Osvaldo Vieira International Airport',
                'iata_code_name' => 'OXB - Osvaldo Vieira International Airport',
            ],
            [
                'iata_code' => 'MLW',
                'name' => 'Spriggs Payne Airport',
                'iata_code_name' => 'MLW - Spriggs Payne Airport',
            ],
            [
                'iata_code' => 'ROB',
                'name' => 'Roberts International Airport',
                'iata_code_name' => 'ROB - Roberts International Airport',
            ],
            [
                'iata_code' => 'AGA',
                'name' => 'Al Massira Airport',
                'iata_code_name' => 'AGA - Al Massira Airport',
            ],
            [
                'iata_code' => 'TTA',
                'name' => 'Tan Tan Airport',
                'iata_code_name' => 'TTA - Tan Tan Airport',
            ],
            [
                'iata_code' => 'OZG',
                'name' => 'Zagora Airport',
                'iata_code_name' => 'OZG - Zagora Airport',
            ],
            [
                'iata_code' => 'UAR',
                'name' => 'Bouarfa Airport',
                'iata_code_name' => 'UAR - Bouarfa Airport',
            ],
            [
                'iata_code' => 'FEZ',
                'name' => 'Fes Sa茂ss International Airport',
                'iata_code_name' => 'FEZ - Fes Sa茂ss International Airport',
            ],
            [
                'iata_code' => 'ERH',
                'name' => 'Moulay Ali Cherif Airport',
                'iata_code_name' => 'ERH - Moulay Ali Cherif Airport',
            ],
            [
                'iata_code' => 'MEK',
                'name' => 'Bassatine Airport',
                'iata_code_name' => 'MEK - Bassatine Airport',
            ],
            [
                'iata_code' => 'OUD',
                'name' => 'Oujda Angads Airport',
                'iata_code_name' => 'OUD - Oujda Angads Airport',
            ],
            [
                'iata_code' => 'SMW',
                'name' => 'Smara Airport',
                'iata_code_name' => 'SMW - Smara Airport',
            ],
            [
                'iata_code' => 'RBA',
                'name' => 'Rabat-Sal茅 Airport',
                'iata_code_name' => 'RBA - Rabat-Sal茅 Airport',
            ],
            [
                'iata_code' => 'VIL',
                'name' => 'Dakhla Airport',
                'iata_code_name' => 'VIL - Dakhla Airport',
            ],
            [
                'iata_code' => 'ESU',
                'name' => 'Essaouira-Mogador Airport',
                'iata_code_name' => 'ESU - Essaouira-Mogador Airport',
            ],
            [
                'iata_code' => 'EUN',
                'name' => 'Hassan I Airport',
                'iata_code_name' => 'EUN - Hassan I Airport',
            ],
            [
                'iata_code' => 'CMN',
                'name' => 'Mohammed V International Airport',
                'iata_code_name' => 'CMN - Mohammed V International Airport',
            ],
            [
                'iata_code' => 'NDR',
                'name' => 'Nador Al Aaroui International Airport',
                'iata_code_name' => 'NDR - Nador Al Aaroui International Airport',
            ],
            [
                'iata_code' => 'RAK',
                'name' => 'Menara Airport',
                'iata_code_name' => 'RAK - Menara Airport',
            ],
            [
                'iata_code' => 'NNA',
                'name' => 'Kenitra Air Base',
                'iata_code_name' => 'NNA - Kenitra Air Base',
            ],
            [
                'iata_code' => 'OZZ',
                'name' => 'Ouarzazate Airport',
                'iata_code_name' => 'OZZ - Ouarzazate Airport',
            ],
            [
                'iata_code' => 'AHU',
                'name' => 'Cherif Al Idrissi Airport',
                'iata_code_name' => 'AHU - Cherif Al Idrissi Airport',
            ],
            [
                'iata_code' => 'TTU',
                'name' => 'Sania Ramel Airport',
                'iata_code_name' => 'TTU - Sania Ramel Airport',
            ],
            [
                'iata_code' => 'TNG',
                'name' => 'Tangier Ibn Battuta Airport',
                'iata_code_name' => 'TNG - Tangier Ibn Battuta Airport',
            ],
            [
                'iata_code' => 'DSS',
                'name' => 'Blaise Diagne International Airport',
                'iata_code_name' => 'DSS - Blaise Diagne International Airport',
            ],
            [
                'iata_code' => 'ZIG',
                'name' => 'Ziguinchor Airport',
                'iata_code_name' => 'ZIG - Ziguinchor Airport',
            ],
            [
                'iata_code' => 'CSK',
                'name' => 'Cap Skirring Airport',
                'iata_code_name' => 'CSK - Cap Skirring Airport',
            ],
            [
                'iata_code' => 'KLC',
                'name' => 'Kaolack Airport',
                'iata_code_name' => 'KLC - Kaolack Airport',
            ],
            [
                'iata_code' => 'DKR',
                'name' => 'L茅opold S茅dar Senghor International Airport',
                'iata_code_name' => 'DKR - L茅opold S茅dar Senghor International Airport',
            ],
            [
                'iata_code' => 'MAX',
                'name' => 'Ouro Sogui Airport',
                'iata_code_name' => 'MAX - Ouro Sogui Airport',
            ],
            [
                'iata_code' => 'XLS',
                'name' => 'Saint Louis Airport',
                'iata_code_name' => 'XLS - Saint Louis Airport',
            ],
            [
                'iata_code' => 'BXE',
                'name' => 'Bakel Airport',
                'iata_code_name' => 'BXE - Bakel Airport',
            ],
            [
                'iata_code' => 'KGG',
                'name' => 'K茅dougou Airport',
                'iata_code_name' => 'KGG - K茅dougou Airport',
            ],
            [
                'iata_code' => 'TUD',
                'name' => 'Tambacounda Airport',
                'iata_code_name' => 'TUD - Tambacounda Airport',
            ],
            [
                'iata_code' => 'NKC',
                'name' => 'Nouakchott鈥揙umtounsy International Airport',
                'iata_code_name' => 'NKC - Nouakchott鈥揙umtounsy International Airport',
            ],
            [
                'iata_code' => 'ATR',
                'name' => 'Atar International Airport',
                'iata_code_name' => 'ATR - Atar International Airport',
            ],
            [
                'iata_code' => 'NDB',
                'name' => 'Nouadhibou International Airport',
                'iata_code_name' => 'NDB - Nouadhibou International Airport',
            ],
            [
                'iata_code' => 'CKY',
                'name' => 'Conakry International Airport',
                'iata_code_name' => 'CKY - Conakry International Airport',
            ],
            [
                'iata_code' => 'SID',
                'name' => 'Am铆lcar Cabral International Airport',
                'iata_code_name' => 'SID - Am铆lcar Cabral International Airport',
            ],
            [
                'iata_code' => 'BVC',
                'name' => 'Rabil Airport',
                'iata_code_name' => 'BVC - Rabil Airport',
            ],
            [
                'iata_code' => 'MMO',
                'name' => 'Maio Airport',
                'iata_code_name' => 'MMO - Maio Airport',
            ],
            [
                'iata_code' => 'RAI',
                'name' => 'Nelson Mandela International Airport',
                'iata_code_name' => 'RAI - Nelson Mandela International Airport',
            ],
            [
                'iata_code' => 'SNE',
                'name' => 'Pregui莽a Airport',
                'iata_code_name' => 'SNE - Pregui莽a Airport',
            ],
            [
                'iata_code' => 'VXE',
                'name' => 'S茫o Pedro Airport',
                'iata_code_name' => 'VXE - S茫o Pedro Airport',
            ],
            [
                'iata_code' => 'ADD',
                'name' => 'Addis Ababa Bole International Airport',
                'iata_code_name' => 'ADD - Addis Ababa Bole International Airport',
            ],
            [
                'iata_code' => 'AMH',
                'name' => 'Arba Minch Airport',
                'iata_code_name' => 'AMH - Arba Minch Airport',
            ],
            [
                'iata_code' => 'AXU',
                'name' => 'Axum Airport',
                'iata_code_name' => 'AXU - Axum Airport',
            ],
            [
                'iata_code' => 'BJR',
                'name' => 'Bahir Dar Airport',
                'iata_code_name' => 'BJR - Bahir Dar Airport',
            ],
            [
                'iata_code' => 'DIR',
                'name' => 'Aba Tenna Dejazmach Yilma International Airport',
                'iata_code_name' => 'DIR - Aba Tenna Dejazmach Yilma International Airport',
            ],
            [
                'iata_code' => 'GMB',
                'name' => 'Gambela Airport',
                'iata_code_name' => 'GMB - Gambela Airport',
            ],
            [
                'iata_code' => 'GDQ',
                'name' => 'Gondar Airport',
                'iata_code_name' => 'GDQ - Gondar Airport',
            ],
            [
                'iata_code' => 'GDE',
                'name' => 'Gode Airport',
                'iata_code_name' => 'GDE - Gode Airport',
            ],
            [
                'iata_code' => 'QHR',
                'name' => 'Harar Meda Airport',
                'iata_code_name' => 'QHR - Harar Meda Airport',
            ],
            [
                'iata_code' => 'JIJ',
                'name' => 'Wilwal International Airport',
                'iata_code_name' => 'JIJ - Wilwal International Airport',
            ],
            [
                'iata_code' => 'JIM',
                'name' => 'Jimma Airport',
                'iata_code_name' => 'JIM - Jimma Airport',
            ],
            [
                'iata_code' => 'ABK',
                'name' => 'Kebri Dahar Airport',
                'iata_code_name' => 'ABK - Kebri Dahar Airport',
            ],
            [
                'iata_code' => 'AWA',
                'name' => 'Hawassa International Airport',
                'iata_code_name' => 'AWA - Hawassa International Airport',
            ],
            [
                'iata_code' => 'MQX',
                'name' => 'Alula Aba Nega Airport',
                'iata_code_name' => 'MQX - Alula Aba Nega Airport',
            ],
            [
                'iata_code' => 'ASO',
                'name' => 'Asosa Airport',
                'iata_code_name' => 'ASO - Asosa Airport',
            ],
            [
                'iata_code' => 'BJM',
                'name' => 'Bujumbura Melchior Ndadaye International Airport',
                'iata_code_name' => 'BJM - Bujumbura Melchior Ndadaye International Airport',
            ],
            [
                'iata_code' => 'HGA',
                'name' => 'Egal International Airport',
                'iata_code_name' => 'HGA - Egal International Airport',
            ],
            [
                'iata_code' => 'BBO',
                'name' => 'Berbera Airport',
                'iata_code_name' => 'BBO - Berbera Airport',
            ],
            [
                'iata_code' => 'KMU',
                'name' => 'Kismayo Airport',
                'iata_code_name' => 'KMU - Kismayo Airport',
            ],
            [
                'iata_code' => 'MGQ',
                'name' => 'Aden Adde International Airport',
                'iata_code_name' => 'MGQ - Aden Adde International Airport',
            ],
            [
                'iata_code' => 'JIB',
                'name' => 'Djibouti-Ambouli Airport',
                'iata_code_name' => 'JIB - Djibouti-Ambouli Airport',
            ],
            [
                'iata_code' => 'RDL',
                'name' => 'Bardawil International Airport',
                'iata_code_name' => 'RDL - Bardawil International Airport',
            ],
            [
                'iata_code' => 'DBB',
                'name' => 'El Alamein International Airport',
                'iata_code_name' => 'DBB - El Alamein International Airport',
            ],
            [
                'iata_code' => 'ATZ',
                'name' => 'Asyut International Airport',
                'iata_code_name' => 'ATZ - Asyut International Airport',
            ],
            [
                'iata_code' => 'HBE',
                'name' => 'Borj El Arab International Airport',
                'iata_code_name' => 'HBE - Borj El Arab International Airport',
            ],
            [
                'iata_code' => 'ABS',
                'name' => 'Abu Simbel Airport',
                'iata_code_name' => 'ABS - Abu Simbel Airport',
            ],
            [
                'iata_code' => 'CAI',
                'name' => 'Cairo International Airport',
                'iata_code_name' => 'CAI - Cairo International Airport',
            ],
            [
                'iata_code' => 'CCE',
                'name' => 'Capital International Airport',
                'iata_code_name' => 'CCE - Capital International Airport',
            ],
            [
                'iata_code' => 'HRG',
                'name' => 'Hurghada International Airport',
                'iata_code_name' => 'HRG - Hurghada International Airport',
            ],
            [
                'iata_code' => 'EGH',
                'name' => 'El Jora Airport',
                'iata_code_name' => 'EGH - El Jora Airport',
            ],
            [
                'iata_code' => 'LXR',
                'name' => 'Luxor International Airport',
                'iata_code_name' => 'LXR - Luxor International Airport',
            ],
            [
                'iata_code' => 'RMF',
                'name' => 'Marsa Alam International Airport',
                'iata_code_name' => 'RMF - Marsa Alam International Airport',
            ],
            [
                'iata_code' => 'MUH',
                'name' => 'Marsa Matruh International Airport',
                'iata_code_name' => 'MUH - Marsa Matruh International Airport',
            ],
            [
                'iata_code' => 'PSD',
                'name' => 'Port Said International Airport',
                'iata_code_name' => 'PSD - Port Said International Airport',
            ],
            [
                'iata_code' => 'SKV',
                'name' => 'Saint Catherine International Airport',
                'iata_code_name' => 'SKV - Saint Catherine International Airport',
            ],
            [
                'iata_code' => 'HMB',
                'name' => 'Sohag International Airport',
                'iata_code_name' => 'HMB - Sohag International Airport',
            ],
            [
                'iata_code' => 'SSH',
                'name' => 'Sharm El Sheikh International Airport',
                'iata_code_name' => 'SSH - Sharm El Sheikh International Airport',
            ],
            [
                'iata_code' => 'ASW',
                'name' => 'Aswan International Airport',
                'iata_code_name' => 'ASW - Aswan International Airport',
            ],
            [
                'iata_code' => 'SPX',
                'name' => 'Sphinx International Airport',
                'iata_code_name' => 'SPX - Sphinx International Airport',
            ],
            [
                'iata_code' => 'TCP',
                'name' => 'Taba International Airport',
                'iata_code_name' => 'TCP - Taba International Airport',
            ],
            [
                'iata_code' => 'ASM',
                'name' => 'Asmara International Airport',
                'iata_code_name' => 'ASM - Asmara International Airport',
            ],
            [
                'iata_code' => 'MSW',
                'name' => 'Massawa International Airport',
                'iata_code_name' => 'MSW - Massawa International Airport',
            ],
            [
                'iata_code' => 'ASA',
                'name' => 'Assab International Airport',
                'iata_code_name' => 'ASA - Assab International Airport',
            ],
            [
                'iata_code' => 'JUB',
                'name' => 'Juba International Airport',
                'iata_code_name' => 'JUB - Juba International Airport',
            ],
            [
                'iata_code' => 'ASV',
                'name' => 'Amboseli Airport',
                'iata_code_name' => 'ASV - Amboseli Airport',
            ],
            [
                'iata_code' => 'EDL',
                'name' => 'Eldoret International Airport',
                'iata_code_name' => 'EDL - Eldoret International Airport',
            ],
            [
                'iata_code' => 'NBO',
                'name' => 'Jomo Kenyatta International Airport',
                'iata_code_name' => 'NBO - Jomo Kenyatta International Airport',
            ],
            [
                'iata_code' => 'KIS',
                'name' => 'Kisumu Airport',
                'iata_code_name' => 'KIS - Kisumu Airport',
            ],
            [
                'iata_code' => 'KTL',
                'name' => 'Kitale Airport',
                'iata_code_name' => 'KTL - Kitale Airport',
            ],
            [
                'iata_code' => 'LKG',
                'name' => 'Lokichogio Airport',
                'iata_code_name' => 'LKG - Lokichogio Airport',
            ],
            [
                'iata_code' => 'LOK',
                'name' => 'Lodwar Airport',
                'iata_code_name' => 'LOK - Lodwar Airport',
            ],
            [
                'iata_code' => 'LAU',
                'name' => 'Manda Airport',
                'iata_code_name' => 'LAU - Manda Airport',
            ],
            [
                'iata_code' => 'MYD',
                'name' => 'Malindi Airport',
                'iata_code_name' => 'MYD - Malindi Airport',
            ],
            [
                'iata_code' => 'MBA',
                'name' => 'Moi International Airport',
                'iata_code_name' => 'MBA - Moi International Airport',
            ],
            [
                'iata_code' => 'MRE',
                'name' => 'Mara Serena Lodge Airstrip',
                'iata_code_name' => 'MRE - Mara Serena Lodge Airstrip',
            ],
            [
                'iata_code' => 'NYK',
                'name' => 'Nanyuki Airport',
                'iata_code_name' => 'NYK - Nanyuki Airport',
            ],
            [
                'iata_code' => 'WIL',
                'name' => 'Nairobi Wilson Airport',
                'iata_code_name' => 'WIL - Nairobi Wilson Airport',
            ],
            [
                'iata_code' => 'WJR',
                'name' => 'Wajir Airport',
                'iata_code_name' => 'WJR - Wajir Airport',
            ],
            [
                'iata_code' => 'SRX',
                'name' => 'Sirt International Airport / Ghardabiya Airbase',
                'iata_code_name' => 'SRX - Sirt International Airport / Ghardabiya Airbase',
            ],
            [
                'iata_code' => 'GHT',
                'name' => 'Ghat Airport',
                'iata_code_name' => 'GHT - Ghat Airport',
            ],
            [
                'iata_code' => 'AKF',
                'name' => 'Kufra Airport',
                'iata_code_name' => 'AKF - Kufra Airport',
            ],
            [
                'iata_code' => 'BEN',
                'name' => 'Benina International Airport',
                'iata_code_name' => 'BEN - Benina International Airport',
            ],
            [
                'iata_code' => 'MJI',
                'name' => 'Mitiga International Airport',
                'iata_code_name' => 'MJI - Mitiga International Airport',
            ],
            [
                'iata_code' => 'LAQ',
                'name' => 'Al Abraq International Airport',
                'iata_code_name' => 'LAQ - Al Abraq International Airport',
            ],
            [
                'iata_code' => 'SEB',
                'name' => 'Sabha Airport',
                'iata_code_name' => 'SEB - Sabha Airport',
            ],
            [
                'iata_code' => 'LMQ',
                'name' => 'Marsa al Brega Airport',
                'iata_code_name' => 'LMQ - Marsa al Brega Airport',
            ],
            [
                'iata_code' => 'LTD',
                'name' => 'Ghadames East Airport',
                'iata_code_name' => 'LTD - Ghadames East Airport',
            ],
            [
                'iata_code' => 'GYI',
                'name' => 'Gisenyi Airport',
                'iata_code_name' => 'GYI - Gisenyi Airport',
            ],
            [
                'iata_code' => 'KGL',
                'name' => 'Kigali International Airport',
                'iata_code_name' => 'KGL - Kigali International Airport',
            ],
            [
                'iata_code' => 'KME',
                'name' => 'Kamembe Airport',
                'iata_code_name' => 'KME - Kamembe Airport',
            ],
            [
                'iata_code' => 'DOG',
                'name' => 'Dongola Airport',
                'iata_code_name' => 'DOG - Dongola Airport',
            ],
            [
                'iata_code' => 'ELF',
                'name' => 'El Fasher Airport',
                'iata_code_name' => 'ELF - El Fasher Airport',
            ],
            [
                'iata_code' => 'KSL',
                'name' => 'Kassala Airport',
                'iata_code_name' => 'KSL - Kassala Airport',
            ],
            [
                'iata_code' => 'MWE',
                'name' => 'Merowe Airport',
                'iata_code_name' => 'MWE - Merowe Airport',
            ],
            [
                'iata_code' => 'UYL',
                'name' => 'Nyala Airport',
                'iata_code_name' => 'UYL - Nyala Airport',
            ],
            [
                'iata_code' => 'EBD',
                'name' => 'El-Obeid Airport',
                'iata_code_name' => 'EBD - El-Obeid Airport',
            ],
            [
                'iata_code' => 'PZU',
                'name' => 'Port Sudan New International Airport',
                'iata_code_name' => 'PZU - Port Sudan New International Airport',
            ],
            [
                'iata_code' => 'KRT',
                'name' => 'Khartoum International Airport',
                'iata_code_name' => 'KRT - Khartoum International Airport',
            ],
            [
                'iata_code' => 'MAK',
                'name' => 'Malakal Airport',
                'iata_code_name' => 'MAK - Malakal Airport',
            ],
            [
                'iata_code' => 'WUU',
                'name' => 'Wau Airport',
                'iata_code_name' => 'WUU - Wau Airport',
            ],
            [
                'iata_code' => 'ARK',
                'name' => 'Arusha Airport',
                'iata_code_name' => 'ARK - Arusha Airport',
            ],
            [
                'iata_code' => 'DAR',
                'name' => 'Julius Nyerere International Airport',
                'iata_code_name' => 'DAR - Julius Nyerere International Airport',
            ],
            [
                'iata_code' => 'DOD',
                'name' => 'Dodoma Airport',
                'iata_code_name' => 'DOD - Dodoma Airport',
            ],
            [
                'iata_code' => 'MBI',
                'name' => 'Songwe Airport',
                'iata_code_name' => 'MBI - Songwe Airport',
            ],
            [
                'iata_code' => 'IRI',
                'name' => 'Iringa Airport',
                'iata_code_name' => 'IRI - Iringa Airport',
            ],
            [
                'iata_code' => 'JRO',
                'name' => 'Kilimanjaro International Airport',
                'iata_code_name' => 'JRO - Kilimanjaro International Airport',
            ],
            [
                'iata_code' => 'LKY',
                'name' => 'Lake Manyara Airport',
                'iata_code_name' => 'LKY - Lake Manyara Airport',
            ],
            [
                'iata_code' => 'MYW',
                'name' => 'Mtwara Airport',
                'iata_code_name' => 'MYW - Mtwara Airport',
            ],
            [
                'iata_code' => 'MWZ',
                'name' => 'Mwanza Airport',
                'iata_code_name' => 'MWZ - Mwanza Airport',
            ],
            [
                'iata_code' => 'PMA',
                'name' => 'Pemba Airport',
                'iata_code_name' => 'PMA - Pemba Airport',
            ],
            [
                'iata_code' => 'TGT',
                'name' => 'Tanga Airport',
                'iata_code_name' => 'TGT - Tanga Airport',
            ],
            [
                'iata_code' => 'ZNZ',
                'name' => 'Abeid Amani Karume International Airport',
                'iata_code_name' => 'ZNZ - Abeid Amani Karume International Airport',
            ],
            [
                'iata_code' => 'RUA',
                'name' => 'Arua Airport',
                'iata_code_name' => 'RUA - Arua Airport',
            ],
            [
                'iata_code' => 'EBB',
                'name' => 'Entebbe International Airport',
                'iata_code_name' => 'EBB - Entebbe International Airport',
            ],
            [
                'iata_code' => 'ULU',
                'name' => 'Gulu Airport',
                'iata_code_name' => 'ULU - Gulu Airport',
            ],
            [
                'iata_code' => 'SRT',
                'name' => 'Soroti Airport',
                'iata_code_name' => 'SRT - Soroti Airport',
            ],
            [
                'iata_code' => 'HZU',
                'name' => 'Chengdu Huaizhou Airport',
                'iata_code_name' => 'HZU - Chengdu Huaizhou Airport',
            ],
            [
                'iata_code' => 'IBL',
                'name' => 'Indigo Bay Lodge Airport',
                'iata_code_name' => 'IBL - Indigo Bay Lodge Airport',
            ],
            [
                'iata_code' => 'DHX',
                'name' => 'Dhoho International Airport',
                'iata_code_name' => 'DHX - Dhoho International Airport',
            ],
            [
                'iata_code' => 'UGU',
                'name' => 'Bilorai Airport',
                'iata_code_name' => 'UGU - Bilorai Airport',
            ],
            [
                'iata_code' => 'AYJ',
                'name' => 'Ayodhya Airport',
                'iata_code_name' => 'AYJ - Ayodhya Airport',
            ],
            [
                'iata_code' => 'SDW',
                'name' => 'Sindhudurg Airport',
                'iata_code_name' => 'SDW - Sindhudurg Airport',
            ],
            [
                'iata_code' => 'NMI',
                'name' => 'Navi Mumbai International Airport',
                'iata_code_name' => 'NMI - Navi Mumbai International Airport',
            ],
            [
                'iata_code' => 'RQY',
                'name' => 'Rashtrakavi Kuvempu Airport',
                'iata_code_name' => 'RQY - Rashtrakavi Kuvempu Airport',
            ],
            [
                'iata_code' => 'HGI',
                'name' => 'Itanagar Donyi Polo Hollongi Airport',
                'iata_code_name' => 'HGI - Itanagar Donyi Polo Hollongi Airport',
            ],
            [
                'iata_code' => 'AHA',
                'name' => 'Maa Mahamaya Airport',
                'iata_code_name' => 'AHA - Maa Mahamaya Airport',
            ],
            [
                'iata_code' => 'BLD',
                'name' => 'Boulder City Municipal Airport',
                'iata_code_name' => 'BLD - Boulder City Municipal Airport',
            ],
            [
                'iata_code' => 'MFH',
                'name' => 'Mesquite Airport',
                'iata_code_name' => 'MFH - Mesquite Airport',
            ],
            [
                'iata_code' => 'ABE',
                'name' => 'Lehigh Valley International Airport',
                'iata_code_name' => 'ABE - Lehigh Valley International Airport',
            ],
            [
                'iata_code' => 'ABI',
                'name' => 'Abilene Regional Airport',
                'iata_code_name' => 'ABI - Abilene Regional Airport',
            ],
            [
                'iata_code' => 'ABQ',
                'name' => 'Albuquerque International Sunport',
                'iata_code_name' => 'ABQ - Albuquerque International Sunport',
            ],
            [
                'iata_code' => 'ABR',
                'name' => 'Aberdeen Regional Airport',
                'iata_code_name' => 'ABR - Aberdeen Regional Airport',
            ],
            [
                'iata_code' => 'ABY',
                'name' => 'Southwest Georgia Regional Airport',
                'iata_code_name' => 'ABY - Southwest Georgia Regional Airport',
            ],
            [
                'iata_code' => 'ACK',
                'name' => 'Nantucket Memorial Airport',
                'iata_code_name' => 'ACK - Nantucket Memorial Airport',
            ],
            [
                'iata_code' => 'ACT',
                'name' => 'Waco Regional Airport',
                'iata_code_name' => 'ACT - Waco Regional Airport',
            ],
            [
                'iata_code' => 'ACV',
                'name' => 'California Redwood Coast-Humboldt County Airport',
                'iata_code_name' => 'ACV - California Redwood Coast-Humboldt County Airport',
            ],
            [
                'iata_code' => 'ACY',
                'name' => 'Atlantic City International Airport',
                'iata_code_name' => 'ACY - Atlantic City International Airport',
            ],
            [
                'iata_code' => 'ADT',
                'name' => 'Ada Regional Airport',
                'iata_code_name' => 'ADT - Ada Regional Airport',
            ],
            [
                'iata_code' => 'ADW',
                'name' => 'Joint Base Andrews',
                'iata_code_name' => 'ADW - Joint Base Andrews',
            ],
            [
                'iata_code' => 'AEX',
                'name' => 'Alexandria International Airport',
                'iata_code_name' => 'AEX - Alexandria International Airport',
            ],
            [
                'iata_code' => 'AFW',
                'name' => 'Perot Field/Fort Worth Alliance Airport',
                'iata_code_name' => 'AFW - Perot Field/Fort Worth Alliance Airport',
            ],
            [
                'iata_code' => 'AGC',
                'name' => 'Allegheny County Airport',
                'iata_code_name' => 'AGC - Allegheny County Airport',
            ],
            [
                'iata_code' => 'AGS',
                'name' => 'Augusta Regional At Bush Field',
                'iata_code_name' => 'AGS - Augusta Regional At Bush Field',
            ],
            [
                'iata_code' => 'AHN',
                'name' => 'Athens Ben Epps Airport',
                'iata_code_name' => 'AHN - Athens Ben Epps Airport',
            ],
            [
                'iata_code' => 'AIA',
                'name' => 'Alliance Municipal Airport',
                'iata_code_name' => 'AIA - Alliance Municipal Airport',
            ],
            [
                'iata_code' => 'AKC',
                'name' => 'Akron Fulton International Airport',
                'iata_code_name' => 'AKC - Akron Fulton International Airport',
            ],
            [
                'iata_code' => 'ALB',
                'name' => 'Albany International Airport',
                'iata_code_name' => 'ALB - Albany International Airport',
            ],
            [
                'iata_code' => 'ALI',
                'name' => 'Alice International Airport',
                'iata_code_name' => 'ALI - Alice International Airport',
            ],
            [
                'iata_code' => 'ALM',
                'name' => 'Alamogordo White Sands Regional Airport',
                'iata_code_name' => 'ALM - Alamogordo White Sands Regional Airport',
            ],
            [
                'iata_code' => 'ALN',
                'name' => 'St Louis Regional Airport',
                'iata_code_name' => 'ALN - St Louis Regional Airport',
            ],
            [
                'iata_code' => 'ALO',
                'name' => 'Waterloo Regional Airport',
                'iata_code_name' => 'ALO - Waterloo Regional Airport',
            ],
            [
                'iata_code' => 'ALS',
                'name' => 'San Luis Valley Regional Airport/Bergman Field',
                'iata_code_name' => 'ALS - San Luis Valley Regional Airport/Bergman Field',
            ],
            [
                'iata_code' => 'ALW',
                'name' => 'Walla Walla Regional Airport',
                'iata_code_name' => 'ALW - Walla Walla Regional Airport',
            ],
            [
                'iata_code' => 'AMA',
                'name' => 'Rick Husband Amarillo International Airport',
                'iata_code_name' => 'AMA - Rick Husband Amarillo International Airport',
            ],
            [
                'iata_code' => 'ANB',
                'name' => 'Anniston Regional Airport',
                'iata_code_name' => 'ANB - Anniston Regional Airport',
            ],
            [
                'iata_code' => 'AND',
                'name' => 'Anderson Regional Airport',
                'iata_code_name' => 'AND - Anderson Regional Airport',
            ],
            [
                'iata_code' => 'AOO',
                'name' => 'Altoona Blair County Airport',
                'iata_code_name' => 'AOO - Altoona Blair County Airport',
            ],
            [
                'iata_code' => 'APA',
                'name' => 'Centennial Airport',
                'iata_code_name' => 'APA - Centennial Airport',
            ],
            [
                'iata_code' => 'APF',
                'name' => 'Naples Municipal Airport',
                'iata_code_name' => 'APF - Naples Municipal Airport',
            ],
            [
                'iata_code' => 'APG',
                'name' => 'Phillips Army Air Field',
                'iata_code_name' => 'APG - Phillips Army Air Field',
            ],
            [
                'iata_code' => 'APN',
                'name' => 'Alpena County Regional Airport',
                'iata_code_name' => 'APN - Alpena County Regional Airport',
            ],
            [
                'iata_code' => 'ARA',
                'name' => 'Acadiana Regional Airport',
                'iata_code_name' => 'ARA - Acadiana Regional Airport',
            ],
            [
                'iata_code' => 'ART',
                'name' => 'Watertown International Airport',
                'iata_code_name' => 'ART - Watertown International Airport',
            ],
            [
                'iata_code' => 'ASE',
                'name' => 'Aspen-Pitkin County Airport (Sardy Field)',
                'iata_code_name' => 'ASE - Aspen-Pitkin County Airport (Sardy Field)',
            ],
            [
                'iata_code' => 'AST',
                'name' => 'Astoria Regional Airport',
                'iata_code_name' => 'AST - Astoria Regional Airport',
            ],
            [
                'iata_code' => 'ATL',
                'name' => 'Hartsfield Jackson Atlanta International Airport',
                'iata_code_name' => 'ATL - Hartsfield Jackson Atlanta International Airport',
            ],
            [
                'iata_code' => 'ATW',
                'name' => 'Appleton International Airport',
                'iata_code_name' => 'ATW - Appleton International Airport',
            ],
            [
                'iata_code' => 'ATY',
                'name' => 'Watertown Regional Airport',
                'iata_code_name' => 'ATY - Watertown Regional Airport',
            ],
            [
                'iata_code' => 'AUG',
                'name' => 'Augusta State Airport',
                'iata_code_name' => 'AUG - Augusta State Airport',
            ],
            [
                'iata_code' => 'AUS',
                'name' => 'Austin Bergstrom International Airport',
                'iata_code_name' => 'AUS - Austin Bergstrom International Airport',
            ],
            [
                'iata_code' => 'AUW',
                'name' => 'Wausau Downtown Airport',
                'iata_code_name' => 'AUW - Wausau Downtown Airport',
            ],
            [
                'iata_code' => 'AVL',
                'name' => 'Asheville Regional Airport',
                'iata_code_name' => 'AVL - Asheville Regional Airport',
            ],
            [
                'iata_code' => 'AVP',
                'name' => 'Wilkes Barre Scranton International Airport',
                'iata_code_name' => 'AVP - Wilkes Barre Scranton International Airport',
            ],
            [
                'iata_code' => 'AXN',
                'name' => 'Chandler Field',
                'iata_code_name' => 'AXN - Chandler Field',
            ],
            [
                'iata_code' => 'AZO',
                'name' => 'Kalamazoo Battle Creek International Airport',
                'iata_code_name' => 'AZO - Kalamazoo Battle Creek International Airport',
            ],
            [
                'iata_code' => 'BAB',
                'name' => 'Beale Air Force Base',
                'iata_code_name' => 'BAB - Beale Air Force Base',
            ],
            [
                'iata_code' => 'BAD',
                'name' => 'Barksdale Air Force Base',
                'iata_code_name' => 'BAD - Barksdale Air Force Base',
            ],
            [
                'iata_code' => 'BAF',
                'name' => 'Westfield-Barnes Regional Airport',
                'iata_code_name' => 'BAF - Westfield-Barnes Regional Airport',
            ],
            [
                'iata_code' => 'CLU',
                'name' => 'Columbus Municipal Airport',
                'iata_code_name' => 'CLU - Columbus Municipal Airport',
            ],
            [
                'iata_code' => 'BBD',
                'name' => 'Curtis Field',
                'iata_code_name' => 'BBD - Curtis Field',
            ],
            [
                'iata_code' => 'BKG',
                'name' => 'Branson Airport',
                'iata_code_name' => 'BKG - Branson Airport',
            ],
            [
                'iata_code' => 'BCE',
                'name' => 'Bryce Canyon Airport',
                'iata_code_name' => 'BCE - Bryce Canyon Airport',
            ],
            [
                'iata_code' => 'BCT',
                'name' => 'Boca Raton Airport',
                'iata_code_name' => 'BCT - Boca Raton Airport',
            ],
            [
                'iata_code' => 'BDE',
                'name' => 'Baudette International Airport',
                'iata_code_name' => 'BDE - Baudette International Airport',
            ],
            [
                'iata_code' => 'BDL',
                'name' => 'Bradley International Airport',
                'iata_code_name' => 'BDL - Bradley International Airport',
            ],
            [
                'iata_code' => 'BDR',
                'name' => 'Igor I Sikorsky Memorial Airport',
                'iata_code_name' => 'BDR - Igor I Sikorsky Memorial Airport',
            ],
            [
                'iata_code' => 'BED',
                'name' => 'Laurence G Hanscom Field',
                'iata_code_name' => 'BED - Laurence G Hanscom Field',
            ],
            [
                'iata_code' => 'BFD',
                'name' => 'Bradford Regional Airport',
                'iata_code_name' => 'BFD - Bradford Regional Airport',
            ],
            [
                'iata_code' => 'BFF',
                'name' => 'Western Neb. Rgnl/William B. Heilig Airport',
                'iata_code_name' => 'BFF - Western Neb. Rgnl/William B. Heilig Airport',
            ],
            [
                'iata_code' => 'BFI',
                'name' => 'Boeing Field King County International Airport',
                'iata_code_name' => 'BFI - Boeing Field King County International Airport',
            ],
            [
                'iata_code' => 'BFL',
                'name' => 'Meadows Field',
                'iata_code_name' => 'BFL - Meadows Field',
            ],
            [
                'iata_code' => 'BFM',
                'name' => 'Mobile Downtown Airport',
                'iata_code_name' => 'BFM - Mobile Downtown Airport',
            ],
            [
                'iata_code' => 'BGM',
                'name' => 'Greater Binghamton/Edwin A Link field',
                'iata_code_name' => 'BGM - Greater Binghamton/Edwin A Link field',
            ],
            [
                'iata_code' => 'BGR',
                'name' => 'Bangor International Airport',
                'iata_code_name' => 'BGR - Bangor International Airport',
            ],
            [
                'iata_code' => 'BHB',
                'name' => 'Hancock County-Bar Harbor Airport',
                'iata_code_name' => 'BHB - Hancock County-Bar Harbor Airport',
            ],
            [
                'iata_code' => 'BHM',
                'name' => 'Birmingham-Shuttlesworth International Airport',
                'iata_code_name' => 'BHM - Birmingham-Shuttlesworth International Airport',
            ],
            [
                'iata_code' => 'BIF',
                'name' => 'Biggs Army Air Field (Fort Bliss)',
                'iata_code_name' => 'BIF - Biggs Army Air Field (Fort Bliss)',
            ],
            [
                'iata_code' => 'BIH',
                'name' => 'Eastern Sierra Regional Airport',
                'iata_code_name' => 'BIH - Eastern Sierra Regional Airport',
            ],
            [
                'iata_code' => 'BIL',
                'name' => 'Billings Logan International Airport',
                'iata_code_name' => 'BIL - Billings Logan International Airport',
            ],
            [
                'iata_code' => 'BIS',
                'name' => 'Bismarck Municipal Airport',
                'iata_code_name' => 'BIS - Bismarck Municipal Airport',
            ],
            [
                'iata_code' => 'BIX',
                'name' => 'Keesler Air Force Base',
                'iata_code_name' => 'BIX - Keesler Air Force Base',
            ],
            [
                'iata_code' => 'BJC',
                'name' => 'Rocky Mountain Metropolitan Airport',
                'iata_code_name' => 'BJC - Rocky Mountain Metropolitan Airport',
            ],
            [
                'iata_code' => 'BJI',
                'name' => 'Bemidji Regional Airport',
                'iata_code_name' => 'BJI - Bemidji Regional Airport',
            ],
            [
                'iata_code' => 'BKE',
                'name' => 'Baker City Municipal Airport',
                'iata_code_name' => 'BKE - Baker City Municipal Airport',
            ],
            [
                'iata_code' => 'BFK',
                'name' => 'Buckley Space Force Base',
                'iata_code_name' => 'BFK - Buckley Space Force Base',
            ],
            [
                'iata_code' => 'BKL',
                'name' => 'Burke Lakefront Airport',
                'iata_code_name' => 'BKL - Burke Lakefront Airport',
            ],
            [
                'iata_code' => 'BKW',
                'name' => 'Raleigh County Memorial Airport',
                'iata_code_name' => 'BKW - Raleigh County Memorial Airport',
            ],
            [
                'iata_code' => 'BLF',
                'name' => 'Mercer County Airport',
                'iata_code_name' => 'BLF - Mercer County Airport',
            ],
            [
                'iata_code' => 'BLH',
                'name' => 'Blythe Airport',
                'iata_code_name' => 'BLH - Blythe Airport',
            ],
            [
                'iata_code' => 'BLI',
                'name' => 'Bellingham International Airport',
                'iata_code_name' => 'BLI - Bellingham International Airport',
            ],
            [
                'iata_code' => 'BLV',
                'name' => 'Scott AFB/Midamerica Airport',
                'iata_code_name' => 'BLV - Scott AFB/Midamerica Airport',
            ],
            [
                'iata_code' => 'BMG',
                'name' => 'Monroe County Airport',
                'iata_code_name' => 'BMG - Monroe County Airport',
            ],
            [
                'iata_code' => 'BMI',
                'name' => 'Central Illinois Regional Airport at Bloomington-Normal',
                'iata_code_name' => 'BMI - Central Illinois Regional Airport at Bloomington-Normal',
            ],
            [
                'iata_code' => 'BNA',
                'name' => 'Nashville International Airport',
                'iata_code_name' => 'BNA - Nashville International Airport',
            ],
            [
                'iata_code' => 'BNO',
                'name' => 'Burns Municipal Airport',
                'iata_code_name' => 'BNO - Burns Municipal Airport',
            ],
            [
                'iata_code' => 'BOI',
                'name' => 'Boise Air Terminal/Gowen Field',
                'iata_code_name' => 'BOI - Boise Air Terminal/Gowen Field',
            ],
            [
                'iata_code' => 'BOS',
                'name' => 'Logan International Airport',
                'iata_code_name' => 'BOS - Logan International Airport',
            ],
            [
                'iata_code' => 'BPI',
                'name' => 'Miley Memorial Field',
                'iata_code_name' => 'BPI - Miley Memorial Field',
            ],
            [
                'iata_code' => 'WMH',
                'name' => 'Ozark Regional Airport',
                'iata_code_name' => 'WMH - Ozark Regional Airport',
            ],
            [
                'iata_code' => 'BPT',
                'name' => 'Jack Brooks Regional Airport',
                'iata_code_name' => 'BPT - Jack Brooks Regional Airport',
            ],
            [
                'iata_code' => 'BQK',
                'name' => 'Brunswick Golden Isles Airport',
                'iata_code_name' => 'BQK - Brunswick Golden Isles Airport',
            ],
            [
                'iata_code' => 'BRD',
                'name' => 'Brainerd Lakes Regional Airport',
                'iata_code_name' => 'BRD - Brainerd Lakes Regional Airport',
            ],
            [
                'iata_code' => 'BRL',
                'name' => 'Southeast Iowa Regional Airport',
                'iata_code_name' => 'BRL - Southeast Iowa Regional Airport',
            ],
            [
                'iata_code' => 'BRO',
                'name' => 'Brownsville South Padre Island International Airport',
                'iata_code_name' => 'BRO - Brownsville South Padre Island International Airport',
            ],
            [
                'iata_code' => 'BTL',
                'name' => 'Battle Creek Executive Airport at Kellogg Field',
                'iata_code_name' => 'BTL - Battle Creek Executive Airport at Kellogg Field',
            ],
            [
                'iata_code' => 'BTM',
                'name' => 'Bert Mooney Airport',
                'iata_code_name' => 'BTM - Bert Mooney Airport',
            ],
            [
                'iata_code' => 'BTR',
                'name' => 'Baton Rouge Metropolitan Airport',
                'iata_code_name' => 'BTR - Baton Rouge Metropolitan Airport',
            ],
            [
                'iata_code' => 'BTV',
                'name' => 'Burlington International Airport',
                'iata_code_name' => 'BTV - Burlington International Airport',
            ],
            [
                'iata_code' => 'BUF',
                'name' => 'Buffalo Niagara International Airport',
                'iata_code_name' => 'BUF - Buffalo Niagara International Airport',
            ],
            [
                'iata_code' => 'BUR',
                'name' => 'Hollywood Burbank Airport',
                'iata_code_name' => 'BUR - Hollywood Burbank Airport',
            ],
            [
                'iata_code' => 'BFP',
                'name' => 'Beaver County Airport',
                'iata_code_name' => 'BFP - Beaver County Airport',
            ],
            [
                'iata_code' => 'BVY',
                'name' => 'Beverly Regional Airport',
                'iata_code_name' => 'BVY - Beverly Regional Airport',
            ],
            [
                'iata_code' => 'BWG',
                'name' => 'Bowling Green Warren County Regional Airport',
                'iata_code_name' => 'BWG - Bowling Green Warren County Regional Airport',
            ],
            [
                'iata_code' => 'BWI',
                'name' => 'Baltimore/Washington International Thurgood Marshall Airport',
                'iata_code_name' => 'BWI - Baltimore/Washington International Thurgood Marshall Airport',
            ],
            [
                'iata_code' => 'NHZ',
                'name' => 'Brunswick Executive Airport',
                'iata_code_name' => 'NHZ - Brunswick Executive Airport',
            ],
            [
                'iata_code' => 'BYH',
                'name' => 'Arkansas International Airport',
                'iata_code_name' => 'BYH - Arkansas International Airport',
            ],
            [
                'iata_code' => 'BYI',
                'name' => 'Burley Municipal Airport',
                'iata_code_name' => 'BYI - Burley Municipal Airport',
            ],
            [
                'iata_code' => 'BYS',
                'name' => 'Bicycle Lake Army Air Field',
                'iata_code_name' => 'BYS - Bicycle Lake Army Air Field',
            ],
            [
                'iata_code' => 'BZN',
                'name' => 'Bozeman Yellowstone International Airport',
                'iata_code_name' => 'BZN - Bozeman Yellowstone International Airport',
            ],
            [
                'iata_code' => 'CAE',
                'name' => 'Columbia Metropolitan Airport',
                'iata_code_name' => 'CAE - Columbia Metropolitan Airport',
            ],
            [
                'iata_code' => 'CAK',
                'name' => 'Akron Canton Regional Airport',
                'iata_code_name' => 'CAK - Akron Canton Regional Airport',
            ],
            [
                'iata_code' => 'CAR',
                'name' => 'Caribou Municipal Airport',
                'iata_code_name' => 'CAR - Caribou Municipal Airport',
            ],
            [
                'iata_code' => 'CBM',
                'name' => 'Columbus Air Force Base',
                'iata_code_name' => 'CBM - Columbus Air Force Base',
            ],
            [
                'iata_code' => 'CCR',
                'name' => 'Buchanan Field',
                'iata_code_name' => 'CCR - Buchanan Field',
            ],
            [
                'iata_code' => 'CCY',
                'name' => 'Northeast Iowa Regional Airport',
                'iata_code_name' => 'CCY - Northeast Iowa Regional Airport',
            ],
            [
                'iata_code' => 'CDC',
                'name' => 'Cedar City Regional Airport',
                'iata_code_name' => 'CDC - Cedar City Regional Airport',
            ],
            [
                'iata_code' => 'CDR',
                'name' => 'Chadron Municipal Airport',
                'iata_code_name' => 'CDR - Chadron Municipal Airport',
            ],
            [
                'iata_code' => 'CDS',
                'name' => 'Childress Municipal Airport',
                'iata_code_name' => 'CDS - Childress Municipal Airport',
            ],
            [
                'iata_code' => 'CEC',
                'name' => 'Jack Mc Namara Field Airport',
                'iata_code_name' => 'CEC - Jack Mc Namara Field Airport',
            ],
            [
                'iata_code' => 'CEF',
                'name' => 'Westover Metropolitan Airport / Westover Air Reserve Base',
                'iata_code_name' => 'CEF - Westover Metropolitan Airport / Westover Air Reserve Base',
            ],
            [
                'iata_code' => 'CEW',
                'name' => 'Bob Sikes Airport',
                'iata_code_name' => 'CEW - Bob Sikes Airport',
            ],
            [
                'iata_code' => 'CEZ',
                'name' => 'Cortez Municipal Airport',
                'iata_code_name' => 'CEZ - Cortez Municipal Airport',
            ],
            [
                'iata_code' => 'CGF',
                'name' => 'Cuyahoga County Airport',
                'iata_code_name' => 'CGF - Cuyahoga County Airport',
            ],
            [
                'iata_code' => 'CGI',
                'name' => 'Cape Girardeau Regional Airport',
                'iata_code_name' => 'CGI - Cape Girardeau Regional Airport',
            ],
            [
                'iata_code' => 'CHA',
                'name' => 'Chattanooga Metropolitan Airport (Lovell Field)',
                'iata_code_name' => 'CHA - Chattanooga Metropolitan Airport (Lovell Field)',
            ],
            [
                'iata_code' => 'CHO',
                'name' => 'Charlottesville Albemarle Airport',
                'iata_code_name' => 'CHO - Charlottesville Albemarle Airport',
            ],
            [
                'iata_code' => 'CHS',
                'name' => 'Charleston International Airport',
                'iata_code_name' => 'CHS - Charleston International Airport',
            ],
            [
                'iata_code' => 'CID',
                'name' => 'The Eastern Iowa Airport',
                'iata_code_name' => 'CID - The Eastern Iowa Airport',
            ],
            [
                'iata_code' => 'CIU',
                'name' => 'Chippewa County International Airport',
                'iata_code_name' => 'CIU - Chippewa County International Airport',
            ],
            [
                'iata_code' => 'CKB',
                'name' => 'North Central West Virginia Airport',
                'iata_code_name' => 'CKB - North Central West Virginia Airport',
            ],
            [
                'iata_code' => 'CLE',
                'name' => 'Cleveland Hopkins International Airport',
                'iata_code_name' => 'CLE - Cleveland Hopkins International Airport',
            ],
            [
                'iata_code' => 'CLL',
                'name' => 'Easterwood Field',
                'iata_code_name' => 'CLL - Easterwood Field',
            ],
            [
                'iata_code' => 'CLM',
                'name' => 'William R Fairchild International Airport',
                'iata_code_name' => 'CLM - William R Fairchild International Airport',
            ],
            [
                'iata_code' => 'CLT',
                'name' => 'Charlotte Douglas International Airport',
                'iata_code_name' => 'CLT - Charlotte Douglas International Airport',
            ],
            [
                'iata_code' => 'CMH',
                'name' => 'John Glenn Columbus International Airport',
                'iata_code_name' => 'CMH - John Glenn Columbus International Airport',
            ],
            [
                'iata_code' => 'CMI',
                'name' => 'University of Illinois Willard Airport',
                'iata_code_name' => 'CMI - University of Illinois Willard Airport',
            ],
            [
                'iata_code' => 'CMX',
                'name' => 'Houghton County Memorial Airport',
                'iata_code_name' => 'CMX - Houghton County Memorial Airport',
            ],
            [
                'iata_code' => 'CNM',
                'name' => 'Cavern City Air Terminal',
                'iata_code_name' => 'CNM - Cavern City Air Terminal',
            ],
            [
                'iata_code' => 'CNU',
                'name' => 'Chanute Martin Johnson Airport',
                'iata_code_name' => 'CNU - Chanute Martin Johnson Airport',
            ],
            [
                'iata_code' => 'CNY',
                'name' => 'Canyonlands Regional Airport',
                'iata_code_name' => 'CNY - Canyonlands Regional Airport',
            ],
            [
                'iata_code' => 'COD',
                'name' => 'Yellowstone Regional Airport',
                'iata_code_name' => 'COD - Yellowstone Regional Airport',
            ],
            [
                'iata_code' => 'COE',
                'name' => 'Coeur D\'Alene Airport - Pappy Boyington Field',
                'iata_code_name' => 'COE - Coeur D\'Alene Airport - Pappy Boyington Field',
            ],
            [
                'iata_code' => 'COF',
                'name' => 'Patrick Space Force Base',
                'iata_code_name' => 'COF - Patrick Space Force Base',
            ],
            [
                'iata_code' => 'CON',
                'name' => 'Concord Municipal Airport',
                'iata_code_name' => 'CON - Concord Municipal Airport',
            ],
            [
                'iata_code' => 'COS',
                'name' => 'City of Colorado Springs Municipal Airport',
                'iata_code_name' => 'COS - City of Colorado Springs Municipal Airport',
            ],
            [
                'iata_code' => 'COU',
                'name' => 'Columbia Regional Airport',
                'iata_code_name' => 'COU - Columbia Regional Airport',
            ],
            [
                'iata_code' => 'CPR',
                'name' => 'Casper-Natrona County International Airport',
                'iata_code_name' => 'CPR - Casper-Natrona County International Airport',
            ],
            [
                'iata_code' => 'CRE',
                'name' => 'Grand Strand Airport',
                'iata_code_name' => 'CRE - Grand Strand Airport',
            ],
            [
                'iata_code' => 'CRG',
                'name' => 'Jacksonville Executive at Craig Airport',
                'iata_code_name' => 'CRG - Jacksonville Executive at Craig Airport',
            ],
            [
                'iata_code' => 'CRP',
                'name' => 'Corpus Christi International Airport',
                'iata_code_name' => 'CRP - Corpus Christi International Airport',
            ],
            [
                'iata_code' => 'CLD',
                'name' => 'McClellan-Palomar Airport',
                'iata_code_name' => 'CLD - McClellan-Palomar Airport',
            ],
            [
                'iata_code' => 'CRW',
                'name' => 'Yeager Airport',
                'iata_code_name' => 'CRW - Yeager Airport',
            ],
            [
                'iata_code' => 'CSG',
                'name' => 'Columbus Metropolitan Airport',
                'iata_code_name' => 'CSG - Columbus Metropolitan Airport',
            ],
            [
                'iata_code' => 'CSV',
                'name' => 'Crossville Memorial Airport Whitson Field',
                'iata_code_name' => 'CSV - Crossville Memorial Airport Whitson Field',
            ],
            [
                'iata_code' => 'CTB',
                'name' => 'Cut Bank International Airport',
                'iata_code_name' => 'CTB - Cut Bank International Airport',
            ],
            [
                'iata_code' => 'CUB',
                'name' => 'Jim Hamilton L.B. Owens Airport',
                'iata_code_name' => 'CUB - Jim Hamilton L.B. Owens Airport',
            ],
            [
                'iata_code' => 'CVG',
                'name' => 'Cincinnati Northern Kentucky International Airport',
                'iata_code_name' => 'CVG - Cincinnati Northern Kentucky International Airport',
            ],
            [
                'iata_code' => 'CVN',
                'name' => 'Clovis Municipal Airport',
                'iata_code_name' => 'CVN - Clovis Municipal Airport',
            ],
            [
                'iata_code' => 'CVO',
                'name' => 'Corvallis Municipal Airport',
                'iata_code_name' => 'CVO - Corvallis Municipal Airport',
            ],
            [
                'iata_code' => 'CVS',
                'name' => 'Cannon Air Force Base',
                'iata_code_name' => 'CVS - Cannon Air Force Base',
            ],
            [
                'iata_code' => 'CWA',
                'name' => 'Central Wisconsin Airport',
                'iata_code_name' => 'CWA - Central Wisconsin Airport',
            ],
            [
                'iata_code' => 'CXO',
                'name' => 'Conroe-North Houston Regional Airport',
                'iata_code_name' => 'CXO - Conroe-North Houston Regional Airport',
            ],
            [
                'iata_code' => 'CYS',
                'name' => 'Cheyenne Regional Jerry Olson Field',
                'iata_code_name' => 'CYS - Cheyenne Regional Jerry Olson Field',
            ],
            [
                'iata_code' => 'DAA',
                'name' => 'Davison Army Air Field',
                'iata_code_name' => 'DAA - Davison Army Air Field',
            ],
            [
                'iata_code' => 'DAB',
                'name' => 'Daytona Beach International Airport',
                'iata_code_name' => 'DAB - Daytona Beach International Airport',
            ],
            [
                'iata_code' => 'DAG',
                'name' => 'Barstow Daggett Airport',
                'iata_code_name' => 'DAG - Barstow Daggett Airport',
            ],
            [
                'iata_code' => 'DAL',
                'name' => 'Dallas Love Field',
                'iata_code_name' => 'DAL - Dallas Love Field',
            ],
            [
                'iata_code' => 'DAN',
                'name' => 'Danville Regional Airport',
                'iata_code_name' => 'DAN - Danville Regional Airport',
            ],
            [
                'iata_code' => 'DAY',
                'name' => 'James M Cox Dayton International Airport',
                'iata_code_name' => 'DAY - James M Cox Dayton International Airport',
            ],
            [
                'iata_code' => 'DBQ',
                'name' => 'Dubuque Regional Airport',
                'iata_code_name' => 'DBQ - Dubuque Regional Airport',
            ],
            [
                'iata_code' => 'DCA',
                'name' => 'Ronald Reagan Washington National Airport',
                'iata_code_name' => 'DCA - Ronald Reagan Washington National Airport',
            ],
            [
                'iata_code' => 'DDC',
                'name' => 'Dodge City Regional Airport',
                'iata_code_name' => 'DDC - Dodge City Regional Airport',
            ],
            [
                'iata_code' => 'DEC',
                'name' => 'Decatur Airport',
                'iata_code_name' => 'DEC - Decatur Airport',
            ],
            [
                'iata_code' => 'DEN',
                'name' => 'Denver International Airport',
                'iata_code_name' => 'DEN - Denver International Airport',
            ],
            [
                'iata_code' => 'DET',
                'name' => 'Coleman A. Young Municipal Airport',
                'iata_code_name' => 'DET - Coleman A. Young Municipal Airport',
            ],
            [
                'iata_code' => 'DFW',
                'name' => 'Dallas Fort Worth International Airport',
                'iata_code_name' => 'DFW - Dallas Fort Worth International Airport',
            ],
            [
                'iata_code' => 'DHN',
                'name' => 'Dothan Regional Airport',
                'iata_code_name' => 'DHN - Dothan Regional Airport',
            ],
            [
                'iata_code' => 'DHT',
                'name' => 'Dalhart Municipal Airport',
                'iata_code_name' => 'DHT - Dalhart Municipal Airport',
            ],
            [
                'iata_code' => 'DIK',
                'name' => 'Dickinson Theodore Roosevelt Regional Airport',
                'iata_code_name' => 'DIK - Dickinson Theodore Roosevelt Regional Airport',
            ],
            [
                'iata_code' => 'DLF',
                'name' => 'Laughlin Air Force Base',
                'iata_code_name' => 'DLF - Laughlin Air Force Base',
            ],
            [
                'iata_code' => 'DLH',
                'name' => 'Duluth International Airport',
                'iata_code_name' => 'DLH - Duluth International Airport',
            ],
            [
                'iata_code' => 'DLS',
                'name' => 'Columbia Gorge Regional Airport',
                'iata_code_name' => 'DLS - Columbia Gorge Regional Airport',
            ],
            [
                'iata_code' => 'DMA',
                'name' => 'Davis Monthan Air Force Base',
                'iata_code_name' => 'DMA - Davis Monthan Air Force Base',
            ],
            [
                'iata_code' => 'DMN',
                'name' => 'Deming Municipal Airport',
                'iata_code_name' => 'DMN - Deming Municipal Airport',
            ],
            [
                'iata_code' => 'DNL',
                'name' => 'Daniel Field',
                'iata_code_name' => 'DNL - Daniel Field',
            ],
            [
                'iata_code' => 'DOV',
                'name' => 'Dover Air Force Base',
                'iata_code_name' => 'DOV - Dover Air Force Base',
            ],
            [
                'iata_code' => 'DPA',
                'name' => 'Dupage Airport',
                'iata_code_name' => 'DPA - Dupage Airport',
            ],
            [
                'iata_code' => 'DRA',
                'name' => 'Desert Rock Airport',
                'iata_code_name' => 'DRA - Desert Rock Airport',
            ],
            [
                'iata_code' => 'DRI',
                'name' => 'Beauregard Regional Airport',
                'iata_code_name' => 'DRI - Beauregard Regional Airport',
            ],
            [
                'iata_code' => 'DRO',
                'name' => 'Durango La Plata County Airport',
                'iata_code_name' => 'DRO - Durango La Plata County Airport',
            ],
            [
                'iata_code' => 'DRT',
                'name' => 'Del Rio International Airport',
                'iata_code_name' => 'DRT - Del Rio International Airport',
            ],
            [
                'iata_code' => 'DSM',
                'name' => 'Des Moines International Airport',
                'iata_code_name' => 'DSM - Des Moines International Airport',
            ],
            [
                'iata_code' => 'DSI',
                'name' => 'Destin Executive Airport',
                'iata_code_name' => 'DSI - Destin Executive Airport',
            ],
            [
                'iata_code' => 'DTW',
                'name' => 'Detroit Metropolitan Wayne County Airport',
                'iata_code_name' => 'DTW - Detroit Metropolitan Wayne County Airport',
            ],
            [
                'iata_code' => 'DUA',
                'name' => 'Durant Regional Airport - Eaker Field',
                'iata_code_name' => 'DUA - Durant Regional Airport - Eaker Field',
            ],
            [
                'iata_code' => 'DUG',
                'name' => 'Bisbee Douglas International Airport',
                'iata_code_name' => 'DUG - Bisbee Douglas International Airport',
            ],
            [
                'iata_code' => 'DUJ',
                'name' => 'DuBois Regional Airport',
                'iata_code_name' => 'DUJ - DuBois Regional Airport',
            ],
            [
                'iata_code' => 'DVL',
                'name' => 'Devils Lake Regional Airport',
                'iata_code_name' => 'DVL - Devils Lake Regional Airport',
            ],
            [
                'iata_code' => 'DXR',
                'name' => 'Danbury Municipal Airport',
                'iata_code_name' => 'DXR - Danbury Municipal Airport',
            ],
            [
                'iata_code' => 'DYS',
                'name' => 'Dyess Air Force Base',
                'iata_code_name' => 'DYS - Dyess Air Force Base',
            ],
            [
                'iata_code' => 'EAR',
                'name' => 'Kearney Regional Airport',
                'iata_code_name' => 'EAR - Kearney Regional Airport',
            ],
            [
                'iata_code' => 'EAT',
                'name' => 'Pangborn Memorial Airport',
                'iata_code_name' => 'EAT - Pangborn Memorial Airport',
            ],
            [
                'iata_code' => 'EAU',
                'name' => 'Chippewa Valley Regional Airport',
                'iata_code_name' => 'EAU - Chippewa Valley Regional Airport',
            ],
            [
                'iata_code' => 'ECG',
                'name' => 'Elizabeth City Regional Airport & Coast Guard Air Station',
                'iata_code_name' => 'ECG - Elizabeth City Regional Airport & Coast Guard Air Station',
            ],
            [
                'iata_code' => 'ECP',
                'name' => 'Northwest Florida Beaches International Airport',
                'iata_code_name' => 'ECP - Northwest Florida Beaches International Airport',
            ],
            [
                'iata_code' => 'EDW',
                'name' => 'Edwards Air Force Base',
                'iata_code_name' => 'EDW - Edwards Air Force Base',
            ],
            [
                'iata_code' => 'EED',
                'name' => 'Needles Airport',
                'iata_code_name' => 'EED - Needles Airport',
            ],
            [
                'iata_code' => 'EEN',
                'name' => 'Dillant Hopkins Airport',
                'iata_code_name' => 'EEN - Dillant Hopkins Airport',
            ],
            [
                'iata_code' => 'EFD',
                'name' => 'Ellington Airport',
                'iata_code_name' => 'EFD - Ellington Airport',
            ],
            [
                'iata_code' => 'EGE',
                'name' => 'Eagle County Regional Airport',
                'iata_code_name' => 'EGE - Eagle County Regional Airport',
            ],
            [
                'iata_code' => 'EGI',
                'name' => 'Duke Field',
                'iata_code_name' => 'EGI - Duke Field',
            ],
            [
                'iata_code' => 'EKA',
                'name' => 'Murray Field',
                'iata_code_name' => 'EKA - Murray Field',
            ],
            [
                'iata_code' => 'EKN',
                'name' => 'Elkins-Randolph County Regional Airport',
                'iata_code_name' => 'EKN - Elkins-Randolph County Regional Airport',
            ],
            [
                'iata_code' => 'EKO',
                'name' => 'Elko Regional Airport',
                'iata_code_name' => 'EKO - Elko Regional Airport',
            ],
            [
                'iata_code' => 'ELD',
                'name' => 'South Arkansas Regional Airport at Goodwin Field',
                'iata_code_name' => 'ELD - South Arkansas Regional Airport at Goodwin Field',
            ],
            [
                'iata_code' => 'ELM',
                'name' => 'Elmira Corning Regional Airport',
                'iata_code_name' => 'ELM - Elmira Corning Regional Airport',
            ],
            [
                'iata_code' => 'LYU',
                'name' => 'Ely Municipal Airport',
                'iata_code_name' => 'LYU - Ely Municipal Airport',
            ],
            [
                'iata_code' => 'ELP',
                'name' => 'El Paso International Airport',
                'iata_code_name' => 'ELP - El Paso International Airport',
            ],
            [
                'iata_code' => 'ELY',
                'name' => 'Ely Airport Yelland Field',
                'iata_code_name' => 'ELY - Ely Airport Yelland Field',
            ],
            [
                'iata_code' => 'END',
                'name' => 'Vance Air Force Base',
                'iata_code_name' => 'END - Vance Air Force Base',
            ],
            [
                'iata_code' => 'ENV',
                'name' => 'Wendover Airport',
                'iata_code_name' => 'ENV - Wendover Airport',
            ],
            [
                'iata_code' => 'ENW',
                'name' => 'Kenosha Regional Airport',
                'iata_code_name' => 'ENW - Kenosha Regional Airport',
            ],
            [
                'iata_code' => 'ERI',
                'name' => 'Erie International Tom Ridge Field',
                'iata_code_name' => 'ERI - Erie International Tom Ridge Field',
            ],
            [
                'iata_code' => 'ESC',
                'name' => 'Delta County Airport',
                'iata_code_name' => 'ESC - Delta County Airport',
            ],
            [
                'iata_code' => 'ESF',
                'name' => 'Esler Army Airfield / Esler Regional Airport',
                'iata_code_name' => 'ESF - Esler Army Airfield / Esler Regional Airport',
            ],
            [
                'iata_code' => 'EUG',
                'name' => 'Mahlon Sweet Field',
                'iata_code_name' => 'EUG - Mahlon Sweet Field',
            ],
            [
                'iata_code' => 'EVV',
                'name' => 'Evansville Regional Airport',
                'iata_code_name' => 'EVV - Evansville Regional Airport',
            ],
            [
                'iata_code' => 'EVW',
                'name' => 'Evanston-Uinta County Airport-Burns Field',
                'iata_code_name' => 'EVW - Evanston-Uinta County Airport-Burns Field',
            ],
            [
                'iata_code' => 'EWB',
                'name' => 'New Bedford Regional Airport',
                'iata_code_name' => 'EWB - New Bedford Regional Airport',
            ],
            [
                'iata_code' => 'EWN',
                'name' => 'Coastal Carolina Regional Airport',
                'iata_code_name' => 'EWN - Coastal Carolina Regional Airport',
            ],
            [
                'iata_code' => 'EWR',
                'name' => 'Newark Liberty International Airport',
                'iata_code_name' => 'EWR - Newark Liberty International Airport',
            ],
            [
                'iata_code' => 'EYW',
                'name' => 'Key West International Airport',
                'iata_code_name' => 'EYW - Key West International Airport',
            ],
            [
                'iata_code' => 'FAF',
                'name' => 'Felker Army Air Field',
                'iata_code_name' => 'FAF - Felker Army Air Field',
            ],
            [
                'iata_code' => 'FAR',
                'name' => 'Hector International Airport',
                'iata_code_name' => 'FAR - Hector International Airport',
            ],
            [
                'iata_code' => 'FAT',
                'name' => 'Fresno Yosemite International Airport',
                'iata_code_name' => 'FAT - Fresno Yosemite International Airport',
            ],
            [
                'iata_code' => 'FAY',
                'name' => 'Fayetteville Regional Airport - Grannis Field',
                'iata_code_name' => 'FAY - Fayetteville Regional Airport - Grannis Field',
            ],
            [
                'iata_code' => 'FBG',
                'name' => 'Simmons Army Air Field',
                'iata_code_name' => 'FBG - Simmons Army Air Field',
            ],
            [
                'iata_code' => 'FCS',
                'name' => 'Butts AAF (Fort Carson) Air Field',
                'iata_code_name' => 'FCS - Butts AAF (Fort Carson) Air Field',
            ],
            [
                'iata_code' => 'FDY',
                'name' => 'Findlay Airport',
                'iata_code_name' => 'FDY - Findlay Airport',
            ],
            [
                'iata_code' => 'FFO',
                'name' => 'Wright-Patterson Air Force Base',
                'iata_code_name' => 'FFO - Wright-Patterson Air Force Base',
            ],
            [
                'iata_code' => 'FRD',
                'name' => 'Friday Harbor Airport',
                'iata_code_name' => 'FRD - Friday Harbor Airport',
            ],
            [
                'iata_code' => 'FHU',
                'name' => 'Sierra Vista Municipal Airport / Libby Army Air Field',
                'iata_code_name' => 'FHU - Sierra Vista Municipal Airport / Libby Army Air Field',
            ],
            [
                'iata_code' => 'FKL',
                'name' => 'Venango Regional Airport',
                'iata_code_name' => 'FKL - Venango Regional Airport',
            ],
            [
                'iata_code' => 'FLG',
                'name' => 'Flagstaff Pulliam International Airport',
                'iata_code_name' => 'FLG - Flagstaff Pulliam International Airport',
            ],
            [
                'iata_code' => 'FLL',
                'name' => 'Fort Lauderdale Hollywood International Airport',
                'iata_code_name' => 'FLL - Fort Lauderdale Hollywood International Airport',
            ],
            [
                'iata_code' => 'FLO',
                'name' => 'Florence Regional Airport',
                'iata_code_name' => 'FLO - Florence Regional Airport',
            ],
            [
                'iata_code' => 'FME',
                'name' => 'Tipton Airport',
                'iata_code_name' => 'FME - Tipton Airport',
            ],
            [
                'iata_code' => 'FMN',
                'name' => 'Four Corners Regional Airport',
                'iata_code_name' => 'FMN - Four Corners Regional Airport',
            ],
            [
                'iata_code' => 'FMY',
                'name' => 'Page Field',
                'iata_code_name' => 'FMY - Page Field',
            ],
            [
                'iata_code' => 'FNL',
                'name' => 'Northern Colorado Regional Airport',
                'iata_code_name' => 'FNL - Northern Colorado Regional Airport',
            ],
            [
                'iata_code' => 'FNT',
                'name' => 'Bishop International Airport',
                'iata_code_name' => 'FNT - Bishop International Airport',
            ],
            [
                'iata_code' => 'FOD',
                'name' => 'Fort Dodge Regional Airport',
                'iata_code_name' => 'FOD - Fort Dodge Regional Airport',
            ],
            [
                'iata_code' => 'FOE',
                'name' => 'Topeka Regional Airport',
                'iata_code_name' => 'FOE - Topeka Regional Airport',
            ],
            [
                'iata_code' => 'FPR',
                'name' => 'St Lucie County International Airport',
                'iata_code_name' => 'FPR - St Lucie County International Airport',
            ],
            [
                'iata_code' => 'FRG',
                'name' => 'Republic Airport',
                'iata_code_name' => 'FRG - Republic Airport',
            ],
            [
                'iata_code' => 'FRI',
                'name' => 'Marshall Army Air Field',
                'iata_code_name' => 'FRI - Marshall Army Air Field',
            ],
            [
                'iata_code' => 'FSD',
                'name' => 'Sioux Falls Regional Airport / Joe Foss Field',
                'iata_code_name' => 'FSD - Sioux Falls Regional Airport / Joe Foss Field',
            ],
            [
                'iata_code' => 'FSI',
                'name' => 'Henry Post Army Air Field',
                'iata_code_name' => 'FSI - Henry Post Army Air Field',
            ],
            [
                'iata_code' => 'FSM',
                'name' => 'Fort Smith Regional Airport',
                'iata_code_name' => 'FSM - Fort Smith Regional Airport',
            ],
            [
                'iata_code' => 'FST',
                'name' => 'Fort Stockton Pecos County Airport',
                'iata_code_name' => 'FST - Fort Stockton Pecos County Airport',
            ],
            [
                'iata_code' => 'FTK',
                'name' => 'Godman Army Air Field',
                'iata_code_name' => 'FTK - Godman Army Air Field',
            ],
            [
                'iata_code' => 'FTW',
                'name' => 'Fort Worth Meacham International Airport',
                'iata_code_name' => 'FTW - Fort Worth Meacham International Airport',
            ],
            [
                'iata_code' => 'FTY',
                'name' => 'Fulton County Airport Brown Field',
                'iata_code_name' => 'FTY - Fulton County Airport Brown Field',
            ],
            [
                'iata_code' => 'FWA',
                'name' => 'Fort Wayne International Airport',
                'iata_code_name' => 'FWA - Fort Wayne International Airport',
            ],
            [
                'iata_code' => 'FXE',
                'name' => 'Fort Lauderdale Executive Airport',
                'iata_code_name' => 'FXE - Fort Lauderdale Executive Airport',
            ],
            [
                'iata_code' => 'FYV',
                'name' => 'Drake Field',
                'iata_code_name' => 'FYV - Drake Field',
            ],
            [
                'iata_code' => 'GCC',
                'name' => 'Northeast Wyoming Regional Airport',
                'iata_code_name' => 'GCC - Northeast Wyoming Regional Airport',
            ],
            [
                'iata_code' => 'GCK',
                'name' => 'Garden City Regional Airport',
                'iata_code_name' => 'GCK - Garden City Regional Airport',
            ],
            [
                'iata_code' => 'GCN',
                'name' => 'Grand Canyon National Park Airport',
                'iata_code_name' => 'GCN - Grand Canyon National Park Airport',
            ],
            [
                'iata_code' => 'GDV',
                'name' => 'Dawson Community Airport',
                'iata_code_name' => 'GDV - Dawson Community Airport',
            ],
            [
                'iata_code' => 'GEG',
                'name' => 'Spokane International Airport',
                'iata_code_name' => 'GEG - Spokane International Airport',
            ],
            [
                'iata_code' => 'GFK',
                'name' => 'Grand Forks International Airport',
                'iata_code_name' => 'GFK - Grand Forks International Airport',
            ],
            [
                'iata_code' => 'GFL',
                'name' => 'Floyd Bennett Memorial Airport',
                'iata_code_name' => 'GFL - Floyd Bennett Memorial Airport',
            ],
            [
                'iata_code' => 'GGG',
                'name' => 'East Texas Regional Airport',
                'iata_code_name' => 'GGG - East Texas Regional Airport',
            ],
            [
                'iata_code' => 'GGW',
                'name' => 'Glasgow Valley County Airport Wokal Field',
                'iata_code_name' => 'GGW - Glasgow Valley County Airport Wokal Field',
            ],
            [
                'iata_code' => 'GJT',
                'name' => 'Grand Junction Regional Airport',
                'iata_code_name' => 'GJT - Grand Junction Regional Airport',
            ],
            [
                'iata_code' => 'GLD',
                'name' => 'Goodland Municipal Airport',
                'iata_code_name' => 'GLD - Goodland Municipal Airport',
            ],
            [
                'iata_code' => 'GLH',
                'name' => 'Mid Delta Regional Airport',
                'iata_code_name' => 'GLH - Mid Delta Regional Airport',
            ],
            [
                'iata_code' => 'GLS',
                'name' => 'Scholes International At Galveston Airport',
                'iata_code_name' => 'GLS - Scholes International At Galveston Airport',
            ],
            [
                'iata_code' => 'GMU',
                'name' => 'Greenville Downtown Airport',
                'iata_code_name' => 'GMU - Greenville Downtown Airport',
            ],
            [
                'iata_code' => 'GNV',
                'name' => 'Gainesville Regional Airport',
                'iata_code_name' => 'GNV - Gainesville Regional Airport',
            ],
            [
                'iata_code' => 'GON',
                'name' => 'Groton New London Airport',
                'iata_code_name' => 'GON - Groton New London Airport',
            ],
            [
                'iata_code' => 'FCA',
                'name' => 'Glacier Park International Airport',
                'iata_code_name' => 'FCA - Glacier Park International Airport',
            ],
            [
                'iata_code' => 'GPT',
                'name' => 'Gulfport Biloxi International Airport',
                'iata_code_name' => 'GPT - Gulfport Biloxi International Airport',
            ],
            [
                'iata_code' => 'GRB',
                'name' => 'Austin Straubel International Airport',
                'iata_code_name' => 'GRB - Austin Straubel International Airport',
            ],
            [
                'iata_code' => 'GRF',
                'name' => 'Gray Army Air Field',
                'iata_code_name' => 'GRF - Gray Army Air Field',
            ],
            [
                'iata_code' => 'GRI',
                'name' => 'Central Nebraska Regional Airport',
                'iata_code_name' => 'GRI - Central Nebraska Regional Airport',
            ],
            [
                'iata_code' => 'GRK',
                'name' => 'Killeen Regional Airport / Robert Gray Army Airfield',
                'iata_code_name' => 'GRK - Killeen Regional Airport / Robert Gray Army Airfield',
            ],
            [
                'iata_code' => 'GRR',
                'name' => 'Gerald R. Ford International Airport',
                'iata_code_name' => 'GRR - Gerald R. Ford International Airport',
            ],
            [
                'iata_code' => 'GSB',
                'name' => 'Seymour Johnson Air Force Base',
                'iata_code_name' => 'GSB - Seymour Johnson Air Force Base',
            ],
            [
                'iata_code' => 'GSO',
                'name' => 'Piedmont Triad International Airport',
                'iata_code_name' => 'GSO - Piedmont Triad International Airport',
            ],
            [
                'iata_code' => 'GSP',
                'name' => 'Greenville Spartanburg International Airport',
                'iata_code_name' => 'GSP - Greenville Spartanburg International Airport',
            ],
            [
                'iata_code' => 'GTF',
                'name' => 'Great Falls International Airport',
                'iata_code_name' => 'GTF - Great Falls International Airport',
            ],
            [
                'iata_code' => 'GTR',
                'name' => 'Golden Triangle Regional Airport',
                'iata_code_name' => 'GTR - Golden Triangle Regional Airport',
            ],
            [
                'iata_code' => 'GUC',
                'name' => 'Gunnison Crested Butte Regional Airport',
                'iata_code_name' => 'GUC - Gunnison Crested Butte Regional Airport',
            ],
            [
                'iata_code' => 'GUP',
                'name' => 'Gallup Municipal Airport',
                'iata_code_name' => 'GUP - Gallup Municipal Airport',
            ],
            [
                'iata_code' => 'GUS',
                'name' => 'Grissom Air Reserve Base',
                'iata_code_name' => 'GUS - Grissom Air Reserve Base',
            ],
            [
                'iata_code' => 'GUY',
                'name' => 'Guymon Municipal Airport',
                'iata_code_name' => 'GUY - Guymon Municipal Airport',
            ],
            [
                'iata_code' => 'GWO',
                'name' => 'Greenwood鈥揕eflore Airport',
                'iata_code_name' => 'GWO - Greenwood鈥揕eflore Airport',
            ],
            [
                'iata_code' => 'PNX',
                'name' => 'North Texas Regional Airport Perrin Field',
                'iata_code_name' => 'PNX - North Texas Regional Airport Perrin Field',
            ],
            [
                'iata_code' => 'GYY',
                'name' => 'Gary Chicago International Airport',
                'iata_code_name' => 'GYY - Gary Chicago International Airport',
            ],
            [
                'iata_code' => 'HBG',
                'name' => 'Hattiesburg Bobby L Chain Municipal Airport',
                'iata_code_name' => 'HBG - Hattiesburg Bobby L Chain Municipal Airport',
            ],
            [
                'iata_code' => 'HBR',
                'name' => 'Hobart Regional Airport',
                'iata_code_name' => 'HBR - Hobart Regional Airport',
            ],
            [
                'iata_code' => 'HDN',
                'name' => 'Yampa Valley Airport',
                'iata_code_name' => 'HDN - Yampa Valley Airport',
            ],
            [
                'iata_code' => 'MNZ',
                'name' => 'Manassas Regional Airport/Harry P. Davis Field',
                'iata_code_name' => 'MNZ - Manassas Regional Airport/Harry P. Davis Field',
            ],
            [
                'iata_code' => 'HFD',
                'name' => 'Hartford Brainard Airport',
                'iata_code_name' => 'HFD - Hartford Brainard Airport',
            ],
            [
                'iata_code' => 'HGR',
                'name' => 'Hagerstown Regional Richard A Henson Field',
                'iata_code_name' => 'HGR - Hagerstown Regional Richard A Henson Field',
            ],
            [
                'iata_code' => 'HHR',
                'name' => 'Jack Northrop Field Hawthorne Municipal Airport',
                'iata_code_name' => 'HHR - Jack Northrop Field Hawthorne Municipal Airport',
            ],
            [
                'iata_code' => 'HIB',
                'name' => 'Range Regional Airport',
                'iata_code_name' => 'HIB - Range Regional Airport',
            ],
            [
                'iata_code' => 'HIF',
                'name' => 'Hill Air Force Base',
                'iata_code_name' => 'HIF - Hill Air Force Base',
            ],
            [
                'iata_code' => 'HII',
                'name' => 'Lake Havasu City International Airport',
                'iata_code_name' => 'HII - Lake Havasu City International Airport',
            ],
            [
                'iata_code' => 'HIO',
                'name' => 'Portland Hillsboro Airport',
                'iata_code_name' => 'HIO - Portland Hillsboro Airport',
            ],
            [
                'iata_code' => 'HKY',
                'name' => 'Hickory Regional Airport',
                'iata_code_name' => 'HKY - Hickory Regional Airport',
            ],
            [
                'iata_code' => 'HLG',
                'name' => 'Wheeling Ohio County Airport',
                'iata_code_name' => 'HLG - Wheeling Ohio County Airport',
            ],
            [
                'iata_code' => 'HLN',
                'name' => 'Helena Regional Airport',
                'iata_code_name' => 'HLN - Helena Regional Airport',
            ],
            [
                'iata_code' => 'HMN',
                'name' => 'Holloman Air Force Base',
                'iata_code_name' => 'HMN - Holloman Air Force Base',
            ],
            [
                'iata_code' => 'HOB',
                'name' => 'Lea County Regional Airport',
                'iata_code_name' => 'HOB - Lea County Regional Airport',
            ],
            [
                'iata_code' => 'HON',
                'name' => 'Huron Regional Airport',
                'iata_code_name' => 'HON - Huron Regional Airport',
            ],
            [
                'iata_code' => 'HOP',
                'name' => 'Campbell Army Airfield (Fort Campbell)',
                'iata_code_name' => 'HOP - Campbell Army Airfield (Fort Campbell)',
            ],
            [
                'iata_code' => 'HOT',
                'name' => 'Memorial Field Airport',
                'iata_code_name' => 'HOT - Memorial Field Airport',
            ],
            [
                'iata_code' => 'HOU',
                'name' => 'William P Hobby Airport',
                'iata_code_name' => 'HOU - William P Hobby Airport',
            ],
            [
                'iata_code' => 'HPN',
                'name' => 'Westchester County Airport',
                'iata_code_name' => 'HPN - Westchester County Airport',
            ],
            [
                'iata_code' => 'HQM',
                'name' => 'Bowerman Airport',
                'iata_code_name' => 'HQM - Bowerman Airport',
            ],
            [
                'iata_code' => 'HRL',
                'name' => 'Valley International Airport',
                'iata_code_name' => 'HRL - Valley International Airport',
            ],
            [
                'iata_code' => 'HRO',
                'name' => 'Boone County Airport',
                'iata_code_name' => 'HRO - Boone County Airport',
            ],
            [
                'iata_code' => 'HST',
                'name' => 'Homestead ARB Airport',
                'iata_code_name' => 'HST - Homestead ARB Airport',
            ],
            [
                'iata_code' => 'HSV',
                'name' => 'Huntsville International Carl T Jones Field',
                'iata_code_name' => 'HSV - Huntsville International Carl T Jones Field',
            ],
            [
                'iata_code' => 'HTS',
                'name' => 'Tri-State Airport / Milton J. Ferguson Field',
                'iata_code_name' => 'HTS - Tri-State Airport / Milton J. Ferguson Field',
            ],
            [
                'iata_code' => 'HUA',
                'name' => 'Redstone Army Air Field',
                'iata_code_name' => 'HUA - Redstone Army Air Field',
            ],
            [
                'iata_code' => 'HUF',
                'name' => 'Terre Haute Regional Airport, Hulman Field',
                'iata_code_name' => 'HUF - Terre Haute Regional Airport, Hulman Field',
            ],
            [
                'iata_code' => 'HUL',
                'name' => 'Houlton International Airport',
                'iata_code_name' => 'HUL - Houlton International Airport',
            ],
            [
                'iata_code' => 'HUT',
                'name' => 'Hutchinson Municipal Airport',
                'iata_code_name' => 'HUT - Hutchinson Municipal Airport',
            ],
            [
                'iata_code' => 'HVN',
                'name' => 'Tweed New Haven Airport',
                'iata_code_name' => 'HVN - Tweed New Haven Airport',
            ],
            [
                'iata_code' => 'HVR',
                'name' => 'Havre City County Airport',
                'iata_code_name' => 'HVR - Havre City County Airport',
            ],
            [
                'iata_code' => 'HHH',
                'name' => 'Hilton Head Airport',
                'iata_code_name' => 'HHH - Hilton Head Airport',
            ],
            [
                'iata_code' => 'HYA',
                'name' => 'Cape Cod Gateway Airport',
                'iata_code_name' => 'HYA - Cape Cod Gateway Airport',
            ],
            [
                'iata_code' => 'HYR',
                'name' => 'Sawyer County Airport',
                'iata_code_name' => 'HYR - Sawyer County Airport',
            ],
            [
                'iata_code' => 'HYS',
                'name' => 'Hays Regional Airport',
                'iata_code_name' => 'HYS - Hays Regional Airport',
            ],
            [
                'iata_code' => 'JFN',
                'name' => 'Northeast Ohio Regional Airport',
                'iata_code_name' => 'JFN - Northeast Ohio Regional Airport',
            ],
            [
                'iata_code' => 'IAB',
                'name' => 'McConnell Air Force Base',
                'iata_code_name' => 'IAB - McConnell Air Force Base',
            ],
            [
                'iata_code' => 'IAD',
                'name' => 'Washington Dulles International Airport',
                'iata_code_name' => 'IAD - Washington Dulles International Airport',
            ],
            [
                'iata_code' => 'IAG',
                'name' => 'Niagara Falls International Airport',
                'iata_code_name' => 'IAG - Niagara Falls International Airport',
            ],
            [
                'iata_code' => 'IAH',
                'name' => 'George Bush Intercontinental Houston Airport',
                'iata_code_name' => 'IAH - George Bush Intercontinental Houston Airport',
            ],
            [
                'iata_code' => 'ICT',
                'name' => 'Wichita Eisenhower National Airport',
                'iata_code_name' => 'ICT - Wichita Eisenhower National Airport',
            ],
            [
                'iata_code' => 'IDA',
                'name' => 'Idaho Falls Regional Airport',
                'iata_code_name' => 'IDA - Idaho Falls Regional Airport',
            ],
            [
                'iata_code' => 'IFP',
                'name' => 'Laughlin Bullhead International Airport',
                'iata_code_name' => 'IFP - Laughlin Bullhead International Airport',
            ],
            [
                'iata_code' => 'IGM',
                'name' => 'Kingman Airport',
                'iata_code_name' => 'IGM - Kingman Airport',
            ],
            [
                'iata_code' => 'IKK',
                'name' => 'Greater Kankakee Airport',
                'iata_code_name' => 'IKK - Greater Kankakee Airport',
            ],
            [
                'iata_code' => 'ILG',
                'name' => 'Wilmington Airport',
                'iata_code_name' => 'ILG - Wilmington Airport',
            ],
            [
                'iata_code' => 'ILM',
                'name' => 'Wilmington International Airport',
                'iata_code_name' => 'ILM - Wilmington International Airport',
            ],
            [
                'iata_code' => 'ILN',
                'name' => 'Wilmington Airpark',
                'iata_code_name' => 'ILN - Wilmington Airpark',
            ],
            [
                'iata_code' => 'IMT',
                'name' => 'Ford Airport',
                'iata_code_name' => 'IMT - Ford Airport',
            ],
            [
                'iata_code' => 'IND',
                'name' => 'Indianapolis International Airport',
                'iata_code_name' => 'IND - Indianapolis International Airport',
            ],
            [
                'iata_code' => 'INK',
                'name' => 'Winkler County Airport',
                'iata_code_name' => 'INK - Winkler County Airport',
            ],
            [
                'iata_code' => 'INL',
                'name' => 'Falls International Airport',
                'iata_code_name' => 'INL - Falls International Airport',
            ],
            [
                'iata_code' => 'INT',
                'name' => 'Smith Reynolds Airport',
                'iata_code_name' => 'INT - Smith Reynolds Airport',
            ],
            [
                'iata_code' => 'INW',
                'name' => 'Winslow Lindbergh Regional Airport',
                'iata_code_name' => 'INW - Winslow Lindbergh Regional Airport',
            ],
            [
                'iata_code' => 'IPL',
                'name' => 'Imperial County Airport',
                'iata_code_name' => 'IPL - Imperial County Airport',
            ],
            [
                'iata_code' => 'IPT',
                'name' => 'Williamsport Regional Airport',
                'iata_code_name' => 'IPT - Williamsport Regional Airport',
            ],
            [
                'iata_code' => 'IRK',
                'name' => 'Kirksville Regional Airport',
                'iata_code_name' => 'IRK - Kirksville Regional Airport',
            ],
            [
                'iata_code' => 'ISM',
                'name' => 'Kissimmee Gateway Airport',
                'iata_code_name' => 'ISM - Kissimmee Gateway Airport',
            ],
            [
                'iata_code' => 'ISO',
                'name' => 'Kinston Regional Jetport At Stallings Field',
                'iata_code_name' => 'ISO - Kinston Regional Jetport At Stallings Field',
            ],
            [
                'iata_code' => 'ISP',
                'name' => 'Long Island Mac Arthur Airport',
                'iata_code_name' => 'ISP - Long Island Mac Arthur Airport',
            ],
            [
                'iata_code' => 'ITH',
                'name' => 'Ithaca Tompkins Regional Airport',
                'iata_code_name' => 'ITH - Ithaca Tompkins Regional Airport',
            ],
            [
                'iata_code' => 'AZA',
                'name' => 'Mesa Gateway Airport',
                'iata_code_name' => 'AZA - Mesa Gateway Airport',
            ],
            [
                'iata_code' => 'JAC',
                'name' => 'Jackson Hole Airport',
                'iata_code_name' => 'JAC - Jackson Hole Airport',
            ],
            [
                'iata_code' => 'JAN',
                'name' => 'Jackson-Medgar Wiley Evers International Airport',
                'iata_code_name' => 'JAN - Jackson-Medgar Wiley Evers International Airport',
            ],
            [
                'iata_code' => 'JAX',
                'name' => 'Jacksonville International Airport',
                'iata_code_name' => 'JAX - Jacksonville International Airport',
            ],
            [
                'iata_code' => 'JBR',
                'name' => 'Jonesboro Municipal Airport',
                'iata_code_name' => 'JBR - Jonesboro Municipal Airport',
            ],
            [
                'iata_code' => 'JCT',
                'name' => 'Kimble County Airport',
                'iata_code_name' => 'JCT - Kimble County Airport',
            ],
            [
                'iata_code' => 'JFK',
                'name' => 'John F Kennedy International Airport',
                'iata_code_name' => 'JFK - John F Kennedy International Airport',
            ],
            [
                'iata_code' => 'JHW',
                'name' => 'Chautauqua County-Jamestown Airport',
                'iata_code_name' => 'JHW - Chautauqua County-Jamestown Airport',
            ],
            [
                'iata_code' => 'JLN',
                'name' => 'Joplin Regional Airport',
                'iata_code_name' => 'JLN - Joplin Regional Airport',
            ],
            [
                'iata_code' => 'JMS',
                'name' => 'Jamestown Regional Airport',
                'iata_code_name' => 'JMS - Jamestown Regional Airport',
            ],
            [
                'iata_code' => 'USA',
                'name' => 'Concord-Padgett Regional Airport',
                'iata_code_name' => 'USA - Concord-Padgett Regional Airport',
            ],
            [
                'iata_code' => 'JST',
                'name' => 'John Murtha Johnstown Cambria County Airport',
                'iata_code_name' => 'JST - John Murtha Johnstown Cambria County Airport',
            ],
            [
                'iata_code' => 'JXN',
                'name' => 'Jackson County Airport/Reynolds Field',
                'iata_code_name' => 'JXN - Jackson County Airport/Reynolds Field',
            ],
            [
                'iata_code' => 'KLS',
                'name' => 'Southwest Washington Regional Airport',
                'iata_code_name' => 'KLS - Southwest Washington Regional Airport',
            ],
            [
                'iata_code' => 'LAA',
                'name' => 'Southeast Colorado Regional Airport',
                'iata_code_name' => 'LAA - Southeast Colorado Regional Airport',
            ],
            [
                'iata_code' => 'LAF',
                'name' => 'Purdue University Airport',
                'iata_code_name' => 'LAF - Purdue University Airport',
            ],
            [
                'iata_code' => 'LAL',
                'name' => 'Lakeland Linder International Airport',
                'iata_code_name' => 'LAL - Lakeland Linder International Airport',
            ],
            [
                'iata_code' => 'LAN',
                'name' => 'Capital City Airport',
                'iata_code_name' => 'LAN - Capital City Airport',
            ],
            [
                'iata_code' => 'LAR',
                'name' => 'Laramie Regional Airport',
                'iata_code_name' => 'LAR - Laramie Regional Airport',
            ],
            [
                'iata_code' => 'LAS',
                'name' => 'Harry Reid International Airport',
                'iata_code_name' => 'LAS - Harry Reid International Airport',
            ],
            [
                'iata_code' => 'LAW',
                'name' => 'Lawton Fort Sill Regional Airport',
                'iata_code_name' => 'LAW - Lawton Fort Sill Regional Airport',
            ],
            [
                'iata_code' => 'LAX',
                'name' => 'Los Angeles International Airport',
                'iata_code_name' => 'LAX - Los Angeles International Airport',
            ],
            [
                'iata_code' => 'LBB',
                'name' => 'Lubbock Preston Smith International Airport',
                'iata_code_name' => 'LBB - Lubbock Preston Smith International Airport',
            ],
            [
                'iata_code' => 'LBE',
                'name' => 'Arnold Palmer Regional Airport',
                'iata_code_name' => 'LBE - Arnold Palmer Regional Airport',
            ],
            [
                'iata_code' => 'LBF',
                'name' => 'North Platte Regional Airport Lee Bird Field',
                'iata_code_name' => 'LBF - North Platte Regional Airport Lee Bird Field',
            ],
            [
                'iata_code' => 'LBL',
                'name' => 'Liberal Mid-America Regional Airport',
                'iata_code_name' => 'LBL - Liberal Mid-America Regional Airport',
            ],
            [
                'iata_code' => 'LBT',
                'name' => 'Lumberton Regional Airport',
                'iata_code_name' => 'LBT - Lumberton Regional Airport',
            ],
            [
                'iata_code' => 'LJN',
                'name' => 'Texas Gulf Coast Regional Airport',
                'iata_code_name' => 'LJN - Texas Gulf Coast Regional Airport',
            ],
            [
                'iata_code' => 'LCH',
                'name' => 'Lake Charles Regional Airport',
                'iata_code_name' => 'LCH - Lake Charles Regional Airport',
            ],
            [
                'iata_code' => 'LCK',
                'name' => 'Rickenbacker International Airport',
                'iata_code_name' => 'LCK - Rickenbacker International Airport',
            ],
            [
                'iata_code' => 'LEB',
                'name' => 'Lebanon Municipal Airport',
                'iata_code_name' => 'LEB - Lebanon Municipal Airport',
            ],
            [
                'iata_code' => 'LEE',
                'name' => 'Leesburg International Airport',
                'iata_code_name' => 'LEE - Leesburg International Airport',
            ],
            [
                'iata_code' => 'LEX',
                'name' => 'Blue Grass Airport',
                'iata_code_name' => 'LEX - Blue Grass Airport',
            ],
            [
                'iata_code' => 'LFI',
                'name' => 'Langley Air Force Base',
                'iata_code_name' => 'LFI - Langley Air Force Base',
            ],
            [
                'iata_code' => 'LFK',
                'name' => 'Angelina County Airport',
                'iata_code_name' => 'LFK - Angelina County Airport',
            ],
            [
                'iata_code' => 'LFT',
                'name' => 'Lafayette Regional Airport',
                'iata_code_name' => 'LFT - Lafayette Regional Airport',
            ],
            [
                'iata_code' => 'LGA',
                'name' => 'LaGuardia Airport',
                'iata_code_name' => 'LGA - LaGuardia Airport',
            ],
            [
                'iata_code' => 'LGB',
                'name' => 'Long Beach Airport (Daugherty Field)',
                'iata_code_name' => 'LGB - Long Beach Airport (Daugherty Field)',
            ],
            [
                'iata_code' => 'LGU',
                'name' => 'Logan-Cache Airport',
                'iata_code_name' => 'LGU - Logan-Cache Airport',
            ],
            [
                'iata_code' => 'LIT',
                'name' => 'Bill & Hillary Clinton National Airport/Adams Field',
                'iata_code_name' => 'LIT - Bill & Hillary Clinton National Airport/Adams Field',
            ],
            [
                'iata_code' => 'LMT',
                'name' => 'Crater Lake-Klamath Regional Airport',
                'iata_code_name' => 'LMT - Crater Lake-Klamath Regional Airport',
            ],
            [
                'iata_code' => 'LND',
                'name' => 'Hunt Field',
                'iata_code_name' => 'LND - Hunt Field',
            ],
            [
                'iata_code' => 'LNK',
                'name' => 'Lincoln Airport',
                'iata_code_name' => 'LNK - Lincoln Airport',
            ],
            [
                'iata_code' => 'LNS',
                'name' => 'Lancaster Airport',
                'iata_code_name' => 'LNS - Lancaster Airport',
            ],
            [
                'iata_code' => 'LOL',
                'name' => 'Derby Field',
                'iata_code_name' => 'LOL - Derby Field',
            ],
            [
                'iata_code' => 'LOU',
                'name' => 'Bowman Field',
                'iata_code_name' => 'LOU - Bowman Field',
            ],
            [
                'iata_code' => 'LOZ',
                'name' => 'London-Corbin Airport/Magee Field',
                'iata_code_name' => 'LOZ - London-Corbin Airport/Magee Field',
            ],
            [
                'iata_code' => 'LRD',
                'name' => 'Laredo International Airport',
                'iata_code_name' => 'LRD - Laredo International Airport',
            ],
            [
                'iata_code' => 'LRF',
                'name' => 'Little Rock Air Force Base',
                'iata_code_name' => 'LRF - Little Rock Air Force Base',
            ],
            [
                'iata_code' => 'LRU',
                'name' => 'Las Cruces International Airport',
                'iata_code_name' => 'LRU - Las Cruces International Airport',
            ],
            [
                'iata_code' => 'LSE',
                'name' => 'La Crosse Regional Airport',
                'iata_code_name' => 'LSE - La Crosse Regional Airport',
            ],
            [
                'iata_code' => 'LSF',
                'name' => 'Lawson Army Air Field',
                'iata_code_name' => 'LSF - Lawson Army Air Field',
            ],
            [
                'iata_code' => 'LSV',
                'name' => 'Nellis Air Force Base',
                'iata_code_name' => 'LSV - Nellis Air Force Base',
            ],
            [
                'iata_code' => 'LTS',
                'name' => 'Altus Air Force Base',
                'iata_code_name' => 'LTS - Altus Air Force Base',
            ],
            [
                'iata_code' => 'LUF',
                'name' => 'Luke Air Force Base',
                'iata_code_name' => 'LUF - Luke Air Force Base',
            ],
            [
                'iata_code' => 'LUK',
                'name' => 'Cincinnati Municipal Airport Lunken Field',
                'iata_code_name' => 'LUK - Cincinnati Municipal Airport Lunken Field',
            ],
            [
                'iata_code' => 'LVM',
                'name' => 'Mission Field',
                'iata_code_name' => 'LVM - Mission Field',
            ],
            [
                'iata_code' => 'LVS',
                'name' => 'Las Vegas Municipal Airport',
                'iata_code_name' => 'LVS - Las Vegas Municipal Airport',
            ],
            [
                'iata_code' => 'LWB',
                'name' => 'Greenbrier Valley Airport',
                'iata_code_name' => 'LWB - Greenbrier Valley Airport',
            ],
            [
                'iata_code' => 'LWM',
                'name' => 'Lawrence Municipal Airport',
                'iata_code_name' => 'LWM - Lawrence Municipal Airport',
            ],
            [
                'iata_code' => 'LWS',
                'name' => 'Lewiston Nez Perce County Airport',
                'iata_code_name' => 'LWS - Lewiston Nez Perce County Airport',
            ],
            [
                'iata_code' => 'LWT',
                'name' => 'Lewistown Municipal Airport',
                'iata_code_name' => 'LWT - Lewistown Municipal Airport',
            ],
            [
                'iata_code' => 'LYH',
                'name' => 'Lynchburg Regional Airport - Preston Glenn Field',
                'iata_code_name' => 'LYH - Lynchburg Regional Airport - Preston Glenn Field',
            ],
            [
                'iata_code' => 'MAF',
                'name' => 'Midland International Air and Space Port',
                'iata_code_name' => 'MAF - Midland International Air and Space Port',
            ],
            [
                'iata_code' => 'MBG',
                'name' => 'Mobridge Municipal Airport',
                'iata_code_name' => 'MBG - Mobridge Municipal Airport',
            ],
            [
                'iata_code' => 'MBS',
                'name' => 'MBS International Airport',
                'iata_code_name' => 'MBS - MBS International Airport',
            ],
            [
                'iata_code' => 'MCB',
                'name' => 'McComb-Pike County Airport / John E Lewis Field',
                'iata_code_name' => 'MCB - McComb-Pike County Airport / John E Lewis Field',
            ],
            [
                'iata_code' => 'MCC',
                'name' => 'McClellan Airfield',
                'iata_code_name' => 'MCC - McClellan Airfield',
            ],
            [
                'iata_code' => 'MCE',
                'name' => 'Merced Regional Macready Field',
                'iata_code_name' => 'MCE - Merced Regional Macready Field',
            ],
            [
                'iata_code' => 'MCF',
                'name' => 'MacDill Air Force Base',
                'iata_code_name' => 'MCF - MacDill Air Force Base',
            ],
            [
                'iata_code' => 'MCI',
                'name' => 'Kansas City International Airport',
                'iata_code_name' => 'MCI - Kansas City International Airport',
            ],
            [
                'iata_code' => 'MCK',
                'name' => 'McCook Ben Nelson Regional Airport',
                'iata_code_name' => 'MCK - McCook Ben Nelson Regional Airport',
            ],
            [
                'iata_code' => 'MCN',
                'name' => 'Middle Georgia Regional Airport',
                'iata_code_name' => 'MCN - Middle Georgia Regional Airport',
            ],
            [
                'iata_code' => 'MCO',
                'name' => 'Orlando International Airport',
                'iata_code_name' => 'MCO - Orlando International Airport',
            ],
            [
                'iata_code' => 'MCW',
                'name' => 'Mason City Municipal Airport',
                'iata_code_name' => 'MCW - Mason City Municipal Airport',
            ],
            [
                'iata_code' => 'MDH',
                'name' => 'Southern Illinois Airport',
                'iata_code_name' => 'MDH - Southern Illinois Airport',
            ],
            [
                'iata_code' => 'MDT',
                'name' => 'Harrisburg International Airport',
                'iata_code_name' => 'MDT - Harrisburg International Airport',
            ],
            [
                'iata_code' => 'MDW',
                'name' => 'Chicago Midway International Airport',
                'iata_code_name' => 'MDW - Chicago Midway International Airport',
            ],
            [
                'iata_code' => 'MEI',
                'name' => 'Key Field / Meridian Regional Airport',
                'iata_code_name' => 'MEI - Key Field / Meridian Regional Airport',
            ],
            [
                'iata_code' => 'MEM',
                'name' => 'Memphis International Airport',
                'iata_code_name' => 'MEM - Memphis International Airport',
            ],
            [
                'iata_code' => 'MER',
                'name' => 'Castle Airport',
                'iata_code_name' => 'MER - Castle Airport',
            ],
            [
                'iata_code' => 'MFD',
                'name' => 'Mansfield Lahm Regional Airport',
                'iata_code_name' => 'MFD - Mansfield Lahm Regional Airport',
            ],
            [
                'iata_code' => 'MFE',
                'name' => 'McAllen Miller International Airport',
                'iata_code_name' => 'MFE - McAllen Miller International Airport',
            ],
            [
                'iata_code' => 'MFR',
                'name' => 'Rogue Valley International Medford Airport',
                'iata_code_name' => 'MFR - Rogue Valley International Medford Airport',
            ],
            [
                'iata_code' => 'MGE',
                'name' => 'Dobbins Air Reserve Base',
                'iata_code_name' => 'MGE - Dobbins Air Reserve Base',
            ],
            [
                'iata_code' => 'MGM',
                'name' => 'Montgomery Regional (Dannelly Field) Airport',
                'iata_code_name' => 'MGM - Montgomery Regional (Dannelly Field) Airport',
            ],
            [
                'iata_code' => 'MGW',
                'name' => 'Morgantown Municipal Airport Walter L. (Bill) Hart Field',
                'iata_code_name' => 'MGW - Morgantown Municipal Airport Walter L. (Bill) Hart Field',
            ],
            [
                'iata_code' => 'MHK',
                'name' => 'Manhattan Regional Airport',
                'iata_code_name' => 'MHK - Manhattan Regional Airport',
            ],
            [
                'iata_code' => 'MHR',
                'name' => 'Sacramento Mather Airport',
                'iata_code_name' => 'MHR - Sacramento Mather Airport',
            ],
            [
                'iata_code' => 'MHT',
                'name' => 'Manchester-Boston Regional Airport',
                'iata_code_name' => 'MHT - Manchester-Boston Regional Airport',
            ],
            [
                'iata_code' => 'MIA',
                'name' => 'Miami International Airport',
                'iata_code_name' => 'MIA - Miami International Airport',
            ],
            [
                'iata_code' => 'MIB',
                'name' => 'Minot Air Force Base',
                'iata_code_name' => 'MIB - Minot Air Force Base',
            ],
            [
                'iata_code' => 'MIE',
                'name' => 'Delaware County Johnson Field',
                'iata_code_name' => 'MIE - Delaware County Johnson Field',
            ],
            [
                'iata_code' => 'MIV',
                'name' => 'Millville Municipal Airport',
                'iata_code_name' => 'MIV - Millville Municipal Airport',
            ],
            [
                'iata_code' => 'MKC',
                'name' => 'Charles B. Wheeler Downtown Airport',
                'iata_code_name' => 'MKC - Charles B. Wheeler Downtown Airport',
            ],
            [
                'iata_code' => 'MKE',
                'name' => 'General Mitchell International Airport',
                'iata_code_name' => 'MKE - General Mitchell International Airport',
            ],
            [
                'iata_code' => 'MKG',
                'name' => 'Muskegon County Airport',
                'iata_code_name' => 'MKG - Muskegon County Airport',
            ],
            [
                'iata_code' => 'MKL',
                'name' => 'McKellar-Sipes Regional Airport',
                'iata_code_name' => 'MKL - McKellar-Sipes Regional Airport',
            ],
            [
                'iata_code' => 'MLB',
                'name' => 'Melbourne Orlando International Airport',
                'iata_code_name' => 'MLB - Melbourne Orlando International Airport',
            ],
            [
                'iata_code' => 'MLC',
                'name' => 'Mc Alester Regional Airport',
                'iata_code_name' => 'MLC - Mc Alester Regional Airport',
            ],
            [
                'iata_code' => 'MLI',
                'name' => 'Quad City International Airport',
                'iata_code_name' => 'MLI - Quad City International Airport',
            ],
            [
                'iata_code' => 'MLS',
                'name' => 'Miles City Airport - Frank Wiley Field',
                'iata_code_name' => 'MLS - Miles City Airport - Frank Wiley Field',
            ],
            [
                'iata_code' => 'MLU',
                'name' => 'Monroe Regional Airport',
                'iata_code_name' => 'MLU - Monroe Regional Airport',
            ],
            [
                'iata_code' => 'MMT',
                'name' => 'Mc Entire Joint National Guard Base',
                'iata_code_name' => 'MMT - Mc Entire Joint National Guard Base',
            ],
            [
                'iata_code' => 'MMU',
                'name' => 'Morristown Municipal Airport',
                'iata_code_name' => 'MMU - Morristown Municipal Airport',
            ],
            [
                'iata_code' => 'MOB',
                'name' => 'Mobile Regional Airport',
                'iata_code_name' => 'MOB - Mobile Regional Airport',
            ],
            [
                'iata_code' => 'MOD',
                'name' => 'Modesto City Co-Harry Sham Field',
                'iata_code_name' => 'MOD - Modesto City Co-Harry Sham Field',
            ],
            [
                'iata_code' => 'MOT',
                'name' => 'Minot International Airport',
                'iata_code_name' => 'MOT - Minot International Airport',
            ],
            [
                'iata_code' => 'MPV',
                'name' => 'Edward F Knapp State Airport',
                'iata_code_name' => 'MPV - Edward F Knapp State Airport',
            ],
            [
                'iata_code' => 'MQY',
                'name' => 'Smyrna Airport',
                'iata_code_name' => 'MQY - Smyrna Airport',
            ],
            [
                'iata_code' => 'MRB',
                'name' => 'Eastern WV Regional Airport/Shepherd Field',
                'iata_code_name' => 'MRB - Eastern WV Regional Airport/Shepherd Field',
            ],
            [
                'iata_code' => 'MRY',
                'name' => 'Monterey Peninsula Airport',
                'iata_code_name' => 'MRY - Monterey Peninsula Airport',
            ],
            [
                'iata_code' => 'MSL',
                'name' => 'Northwest Alabama Regional Airport',
                'iata_code_name' => 'MSL - Northwest Alabama Regional Airport',
            ],
            [
                'iata_code' => 'MSN',
                'name' => 'Dane County Regional Truax Field',
                'iata_code_name' => 'MSN - Dane County Regional Truax Field',
            ],
            [
                'iata_code' => 'MSO',
                'name' => 'Missoula International Airport',
                'iata_code_name' => 'MSO - Missoula International Airport',
            ],
            [
                'iata_code' => 'MSP',
                'name' => 'Minneapolis鈥揝aint Paul International Airport / Wold鈥揅hamberlain Field',
                'iata_code_name' => 'MSP - Minneapolis鈥揝aint Paul International Airport / Wold鈥揅hamberlain Field',
            ],
            [
                'iata_code' => 'MSS',
                'name' => 'Massena International Airport Richards Field',
                'iata_code_name' => 'MSS - Massena International Airport Richards Field',
            ],
            [
                'iata_code' => 'MSY',
                'name' => 'Louis Armstrong New Orleans International Airport',
                'iata_code_name' => 'MSY - Louis Armstrong New Orleans International Airport',
            ],
            [
                'iata_code' => 'MTC',
                'name' => 'Selfridge Air National Guard Base Airport',
                'iata_code_name' => 'MTC - Selfridge Air National Guard Base Airport',
            ],
            [
                'iata_code' => 'MTH',
                'name' => 'The Florida Keys Marathon Airport',
                'iata_code_name' => 'MTH - The Florida Keys Marathon Airport',
            ],
            [
                'iata_code' => 'MTJ',
                'name' => 'Montrose Regional Airport',
                'iata_code_name' => 'MTJ - Montrose Regional Airport',
            ],
            [
                'iata_code' => 'MTN',
                'name' => 'Martin State Airport',
                'iata_code_name' => 'MTN - Martin State Airport',
            ],
            [
                'iata_code' => 'MUI',
                'name' => 'Muir Army Air Field (Fort Indiantown Gap) Airport',
                'iata_code_name' => 'MUI - Muir Army Air Field (Fort Indiantown Gap) Airport',
            ],
            [
                'iata_code' => 'MUO',
                'name' => 'Mountain Home Air Force Base',
                'iata_code_name' => 'MUO - Mountain Home Air Force Base',
            ],
            [
                'iata_code' => 'MWA',
                'name' => 'Veterans Airport of Southern Illinois',
                'iata_code_name' => 'MWA - Veterans Airport of Southern Illinois',
            ],
            [
                'iata_code' => 'MWH',
                'name' => 'Grant County International Airport',
                'iata_code_name' => 'MWH - Grant County International Airport',
            ],
            [
                'iata_code' => 'MXF',
                'name' => 'Maxwell Air Force Base',
                'iata_code_name' => 'MXF - Maxwell Air Force Base',
            ],
            [
                'iata_code' => 'MYL',
                'name' => 'McCall Municipal Airport',
                'iata_code_name' => 'MYL - McCall Municipal Airport',
            ],
            [
                'iata_code' => 'MYR',
                'name' => 'Myrtle Beach International Airport',
                'iata_code_name' => 'MYR - Myrtle Beach International Airport',
            ],
            [
                'iata_code' => 'MYV',
                'name' => 'Yuba County Airport',
                'iata_code_name' => 'MYV - Yuba County Airport',
            ],
            [
                'iata_code' => 'NBG',
                'name' => 'New Orleans NAS JRB/Alvin Callender Field',
                'iata_code_name' => 'NBG - New Orleans NAS JRB/Alvin Callender Field',
            ],
            [
                'iata_code' => 'NEL',
                'name' => 'Lakehurst Maxfield Field Airport',
                'iata_code_name' => 'NEL - Lakehurst Maxfield Field Airport',
            ],
            [
                'iata_code' => 'NEW',
                'name' => 'Lakefront Airport',
                'iata_code_name' => 'NEW - Lakefront Airport',
            ],
            [
                'iata_code' => 'NFL',
                'name' => 'Fallon Naval Air Station',
                'iata_code_name' => 'NFL - Fallon Naval Air Station',
            ],
            [
                'iata_code' => 'FWH',
                'name' => 'NAS Fort Worth JRB / Carswell Field',
                'iata_code_name' => 'FWH - NAS Fort Worth JRB / Carswell Field',
            ],
            [
                'iata_code' => 'NGP',
                'name' => 'Naval Air Station Corpus Christi Truax Field',
                'iata_code_name' => 'NGP - Naval Air Station Corpus Christi Truax Field',
            ],
            [
                'iata_code' => 'NGU',
                'name' => 'Norfolk Naval Station (Chambers Field)',
                'iata_code_name' => 'NGU - Norfolk Naval Station (Chambers Field)',
            ],
            [
                'iata_code' => 'NHK',
                'name' => 'Patuxent River Naval Air Station (Trapnell Field)',
                'iata_code_name' => 'NHK - Patuxent River Naval Air Station (Trapnell Field)',
            ],
            [
                'iata_code' => 'NIP',
                'name' => 'Jacksonville Naval Air Station (Towers Field)',
                'iata_code_name' => 'NIP - Jacksonville Naval Air Station (Towers Field)',
            ],
            [
                'iata_code' => 'NJK',
                'name' => 'El Centro NAF Airport (Vraciu Field)',
                'iata_code_name' => 'NJK - El Centro NAF Airport (Vraciu Field)',
            ],
            [
                'iata_code' => 'NKX',
                'name' => 'Miramar Marine Corps Air Station - Mitscher Field',
                'iata_code_name' => 'NKX - Miramar Marine Corps Air Station - Mitscher Field',
            ],
            [
                'iata_code' => 'NLC',
                'name' => 'Lemoore Naval Air Station (Reeves Field) Airport',
                'iata_code_name' => 'NLC - Lemoore Naval Air Station (Reeves Field) Airport',
            ],
            [
                'iata_code' => 'NPA',
                'name' => 'Naval Air Station Pensacola Forrest Sherman Field',
                'iata_code_name' => 'NPA - Naval Air Station Pensacola Forrest Sherman Field',
            ],
            [
                'iata_code' => 'NQA',
                'name' => 'Millington-Memphis Airport',
                'iata_code_name' => 'NQA - Millington-Memphis Airport',
            ],
            [
                'iata_code' => 'NQI',
                'name' => 'Kingsville Naval Air Station',
                'iata_code_name' => 'NQI - Kingsville Naval Air Station',
            ],
            [
                'iata_code' => 'NQX',
                'name' => 'Naval Air Station Key West/Boca Chica Field',
                'iata_code_name' => 'NQX - Naval Air Station Key West/Boca Chica Field',
            ],
            [
                'iata_code' => 'NRB',
                'name' => 'Naval Station Mayport / Admiral David L McDonald Field',
                'iata_code_name' => 'NRB - Naval Station Mayport / Admiral David L McDonald Field',
            ],
            [
                'iata_code' => 'NSE',
                'name' => 'Whiting Field Naval Air Station - North',
                'iata_code_name' => 'NSE - Whiting Field Naval Air Station - North',
            ],
            [
                'iata_code' => 'NTD',
                'name' => 'Point Mugu Naval Air Station (Naval Base Ventura Co)',
                'iata_code_name' => 'NTD - Point Mugu Naval Air Station (Naval Base Ventura Co)',
            ],
            [
                'iata_code' => 'NTU',
                'name' => 'Oceana Naval Air Station',
                'iata_code_name' => 'NTU - Oceana Naval Air Station',
            ],
            [
                'iata_code' => 'NUQ',
                'name' => 'Moffett Federal Airfield',
                'iata_code_name' => 'NUQ - Moffett Federal Airfield',
            ],
            [
                'iata_code' => 'NUW',
                'name' => 'Whidbey Island Naval Air Station (Ault Field)',
                'iata_code_name' => 'NUW - Whidbey Island Naval Air Station (Ault Field)',
            ],
            [
                'iata_code' => 'NYG',
                'name' => 'Quantico Marine Corps Airfield / Turner Field',
                'iata_code_name' => 'NYG - Quantico Marine Corps Airfield / Turner Field',
            ],
            [
                'iata_code' => 'YUM',
                'name' => 'Yuma International Airport / Marine Corps Air Station Yuma',
                'iata_code_name' => 'YUM - Yuma International Airport / Marine Corps Air Station Yuma',
            ],
            [
                'iata_code' => 'NZY',
                'name' => 'North Island Naval Air Station-Halsey Field',
                'iata_code_name' => 'NZY - North Island Naval Air Station-Halsey Field',
            ],
            [
                'iata_code' => 'OAJ',
                'name' => 'Albert J Ellis Airport',
                'iata_code_name' => 'OAJ - Albert J Ellis Airport',
            ],
            [
                'iata_code' => 'OAK',
                'name' => 'San Francisco Bay Oakland International Airport',
                'iata_code_name' => 'OAK - San Francisco Bay Oakland International Airport',
            ],
            [
                'iata_code' => 'OFF',
                'name' => 'Offutt Air Force Base',
                'iata_code_name' => 'OFF - Offutt Air Force Base',
            ],
            [
                'iata_code' => 'OFK',
                'name' => 'Karl Stefan Memorial Airport',
                'iata_code_name' => 'OFK - Karl Stefan Memorial Airport',
            ],
            [
                'iata_code' => 'OGB',
                'name' => 'Orangeburg Municipal Airport',
                'iata_code_name' => 'OGB - Orangeburg Municipal Airport',
            ],
            [
                'iata_code' => 'OGD',
                'name' => 'Ogden Hinckley Airport',
                'iata_code_name' => 'OGD - Ogden Hinckley Airport',
            ],
            [
                'iata_code' => 'OGS',
                'name' => 'Ogdensburg International Airport',
                'iata_code_name' => 'OGS - Ogdensburg International Airport',
            ],
            [
                'iata_code' => 'OKC',
                'name' => 'Will Rogers World Airport',
                'iata_code_name' => 'OKC - Will Rogers World Airport',
            ],
            [
                'iata_code' => 'OLF',
                'name' => 'L M Clayton Airport',
                'iata_code_name' => 'OLF - L M Clayton Airport',
            ],
            [
                'iata_code' => 'OLM',
                'name' => 'Olympia Regional Airport',
                'iata_code_name' => 'OLM - Olympia Regional Airport',
            ],
            [
                'iata_code' => 'OLS',
                'name' => 'Nogales International Airport',
                'iata_code_name' => 'OLS - Nogales International Airport',
            ],
            [
                'iata_code' => 'OLU',
                'name' => 'Columbus Municipal Airport',
                'iata_code_name' => 'OLU - Columbus Municipal Airport',
            ],
            [
                'iata_code' => 'OMA',
                'name' => 'Eppley Airfield',
                'iata_code_name' => 'OMA - Eppley Airfield',
            ],
            [
                'iata_code' => 'ONO',
                'name' => 'Ontario Municipal Airport',
                'iata_code_name' => 'ONO - Ontario Municipal Airport',
            ],
            [
                'iata_code' => 'ONP',
                'name' => 'Newport Municipal Airport',
                'iata_code_name' => 'ONP - Newport Municipal Airport',
            ],
            [
                'iata_code' => 'ONT',
                'name' => 'Ontario International Airport',
                'iata_code_name' => 'ONT - Ontario International Airport',
            ],
            [
                'iata_code' => 'OPF',
                'name' => 'Miami-Opa Locka Executive Airport',
                'iata_code_name' => 'OPF - Miami-Opa Locka Executive Airport',
            ],
            [
                'iata_code' => 'NCO',
                'name' => 'Quonset State Airport',
                'iata_code_name' => 'NCO - Quonset State Airport',
            ],
            [
                'iata_code' => 'ORD',
                'name' => 'Chicago O\'Hare International Airport',
                'iata_code_name' => 'ORD - Chicago O\'Hare International Airport',
            ],
            [
                'iata_code' => 'ORF',
                'name' => 'Norfolk International Airport',
                'iata_code_name' => 'ORF - Norfolk International Airport',
            ],
            [
                'iata_code' => 'ORH',
                'name' => 'Worcester Regional Airport',
                'iata_code_name' => 'ORH - Worcester Regional Airport',
            ],
            [
                'iata_code' => 'ESD',
                'name' => 'Orcas Island Airport',
                'iata_code_name' => 'ESD - Orcas Island Airport',
            ],
            [
                'iata_code' => 'OSH',
                'name' => 'Wittman Regional Airport',
                'iata_code_name' => 'OSH - Wittman Regional Airport',
            ],
            [
                'iata_code' => 'OSU',
                'name' => 'The Ohio State University Airport - Don Scott Field',
                'iata_code_name' => 'OSU - The Ohio State University Airport - Don Scott Field',
            ],
            [
                'iata_code' => 'OTH',
                'name' => 'Southwest Oregon Regional Airport',
                'iata_code_name' => 'OTH - Southwest Oregon Regional Airport',
            ],
            [
                'iata_code' => 'OTM',
                'name' => 'Ottumwa Regional Airport',
                'iata_code_name' => 'OTM - Ottumwa Regional Airport',
            ],
            [
                'iata_code' => 'OWB',
                'name' => 'Owensboro Daviess County Airport',
                'iata_code_name' => 'OWB - Owensboro Daviess County Airport',
            ],
            [
                'iata_code' => 'OWD',
                'name' => 'Norwood Memorial Airport',
                'iata_code_name' => 'OWD - Norwood Memorial Airport',
            ],
            [
                'iata_code' => 'OXR',
                'name' => 'Oxnard Airport',
                'iata_code_name' => 'OXR - Oxnard Airport',
            ],
            [
                'iata_code' => 'OZR',
                'name' => 'Cairns AAF (Fort Rucker) Air Field',
                'iata_code_name' => 'OZR - Cairns AAF (Fort Rucker) Air Field',
            ],
            [
                'iata_code' => 'PAE',
                'name' => 'Seattle Paine Field International Airport',
                'iata_code_name' => 'PAE - Seattle Paine Field International Airport',
            ],
            [
                'iata_code' => 'PAH',
                'name' => 'Barkley Regional Airport',
                'iata_code_name' => 'PAH - Barkley Regional Airport',
            ],
            [
                'iata_code' => 'PAM',
                'name' => 'Tyndall Air Force Base',
                'iata_code_name' => 'PAM - Tyndall Air Force Base',
            ],
            [
                'iata_code' => 'PAO',
                'name' => 'Palo Alto Airport',
                'iata_code_name' => 'PAO - Palo Alto Airport',
            ],
            [
                'iata_code' => 'PBF',
                'name' => 'Pine Bluff Regional Airport, Grider Field',
                'iata_code_name' => 'PBF - Pine Bluff Regional Airport, Grider Field',
            ],
            [
                'iata_code' => 'PBG',
                'name' => 'Plattsburgh International Airport',
                'iata_code_name' => 'PBG - Plattsburgh International Airport',
            ],
            [
                'iata_code' => 'PBI',
                'name' => 'Palm Beach International Airport',
                'iata_code_name' => 'PBI - Palm Beach International Airport',
            ],
            [
                'iata_code' => 'PDK',
                'name' => 'DeKalb Peachtree Airport',
                'iata_code_name' => 'PDK - DeKalb Peachtree Airport',
            ],
            [
                'iata_code' => 'PDT',
                'name' => 'Eastern Oregon Regional Airport at Pendleton',
                'iata_code_name' => 'PDT - Eastern Oregon Regional Airport at Pendleton',
            ],
            [
                'iata_code' => 'PDX',
                'name' => 'Portland International Airport',
                'iata_code_name' => 'PDX - Portland International Airport',
            ],
            [
                'iata_code' => 'PGA',
                'name' => 'Page Municipal Airport',
                'iata_code_name' => 'PGA - Page Municipal Airport',
            ],
            [
                'iata_code' => 'PGD',
                'name' => 'Punta Gorda Airport',
                'iata_code_name' => 'PGD - Punta Gorda Airport',
            ],
            [
                'iata_code' => 'PGV',
                'name' => 'Pitt-Greenville Airport',
                'iata_code_name' => 'PGV - Pitt-Greenville Airport',
            ],
            [
                'iata_code' => 'PHF',
                'name' => 'Newport News Williamsburg International Airport',
                'iata_code_name' => 'PHF - Newport News Williamsburg International Airport',
            ],
            [
                'iata_code' => 'PHL',
                'name' => 'Philadelphia International Airport',
                'iata_code_name' => 'PHL - Philadelphia International Airport',
            ],
            [
                'iata_code' => 'PHX',
                'name' => 'Phoenix Sky Harbor International Airport',
                'iata_code_name' => 'PHX - Phoenix Sky Harbor International Airport',
            ],
            [
                'iata_code' => 'PIA',
                'name' => 'General Wayne A. Downing Peoria International Airport',
                'iata_code_name' => 'PIA - General Wayne A. Downing Peoria International Airport',
            ],
            [
                'iata_code' => 'PIB',
                'name' => 'Hattiesburg Laurel Regional Airport',
                'iata_code_name' => 'PIB - Hattiesburg Laurel Regional Airport',
            ],
            [
                'iata_code' => 'PIE',
                'name' => 'St. Petersburg Clearwater International Airport',
                'iata_code_name' => 'PIE - St. Petersburg Clearwater International Airport',
            ],
            [
                'iata_code' => 'PIH',
                'name' => 'Pocatello Regional Airport',
                'iata_code_name' => 'PIH - Pocatello Regional Airport',
            ],
            [
                'iata_code' => 'PIR',
                'name' => 'Pierre Regional Airport',
                'iata_code_name' => 'PIR - Pierre Regional Airport',
            ],
            [
                'iata_code' => 'PIT',
                'name' => 'Pittsburgh International Airport',
                'iata_code_name' => 'PIT - Pittsburgh International Airport',
            ],
            [
                'iata_code' => 'PKB',
                'name' => 'Mid Ohio Valley Regional Airport',
                'iata_code_name' => 'PKB - Mid Ohio Valley Regional Airport',
            ],
            [
                'iata_code' => 'PLN',
                'name' => 'Pellston Regional Airport of Emmet County Airport',
                'iata_code_name' => 'PLN - Pellston Regional Airport of Emmet County Airport',
            ],
            [
                'iata_code' => 'PMD',
                'name' => 'Palmdale Regional Airport / USAF Plant 42 Airport',
                'iata_code_name' => 'PMD - Palmdale Regional Airport / USAF Plant 42 Airport',
            ],
            [
                'iata_code' => 'PWY',
                'name' => 'Ralph Wenz Field',
                'iata_code_name' => 'PWY - Ralph Wenz Field',
            ],
            [
                'iata_code' => 'PNC',
                'name' => 'Ponca City Regional Airport',
                'iata_code_name' => 'PNC - Ponca City Regional Airport',
            ],
            [
                'iata_code' => 'PNE',
                'name' => 'Northeast Philadelphia Airport',
                'iata_code_name' => 'PNE - Northeast Philadelphia Airport',
            ],
            [
                'iata_code' => 'PNS',
                'name' => 'Pensacola International Airport',
                'iata_code_name' => 'PNS - Pensacola International Airport',
            ],
            [
                'iata_code' => 'POB',
                'name' => 'Pope Field',
                'iata_code_name' => 'POB - Pope Field',
            ],
            [
                'iata_code' => 'POE',
                'name' => 'Polk Army Air Field',
                'iata_code_name' => 'POE - Polk Army Air Field',
            ],
            [
                'iata_code' => 'POU',
                'name' => 'Dutchess County Airport',
                'iata_code_name' => 'POU - Dutchess County Airport',
            ],
            [
                'iata_code' => 'PQI',
                'name' => 'Presque Isle International Airport',
                'iata_code_name' => 'PQI - Presque Isle International Airport',
            ],
            [
                'iata_code' => 'PRB',
                'name' => 'Paso Robles Municipal Airport',
                'iata_code_name' => 'PRB - Paso Robles Municipal Airport',
            ],
            [
                'iata_code' => 'PRC',
                'name' => 'Prescott International Airport - Ernest A. Love Field',
                'iata_code_name' => 'PRC - Prescott International Airport - Ernest A. Love Field',
            ],
            [
                'iata_code' => 'PRX',
                'name' => 'Cox Field',
                'iata_code_name' => 'PRX - Cox Field',
            ],
            [
                'iata_code' => 'PSC',
                'name' => 'Tri Cities Airport',
                'iata_code_name' => 'PSC - Tri Cities Airport',
            ],
            [
                'iata_code' => 'PSM',
                'name' => 'Portsmouth International at Pease Airport',
                'iata_code_name' => 'PSM - Portsmouth International at Pease Airport',
            ],
            [
                'iata_code' => 'PSP',
                'name' => 'Palm Springs International Airport',
                'iata_code_name' => 'PSP - Palm Springs International Airport',
            ],
            [
                'iata_code' => 'PTK',
                'name' => 'Oakland County International Airport',
                'iata_code_name' => 'PTK - Oakland County International Airport',
            ],
            [
                'iata_code' => 'PUB',
                'name' => 'Pueblo Memorial Airport',
                'iata_code_name' => 'PUB - Pueblo Memorial Airport',
            ],
            [
                'iata_code' => 'PUW',
                'name' => 'Pullman-Moscow Regional Airport',
                'iata_code_name' => 'PUW - Pullman-Moscow Regional Airport',
            ],
            [
                'iata_code' => 'PVD',
                'name' => 'Theodore Francis Green State Airport',
                'iata_code_name' => 'PVD - Theodore Francis Green State Airport',
            ],
            [
                'iata_code' => 'PVU',
                'name' => 'Provo-Utah Lake International Airport',
                'iata_code_name' => 'PVU - Provo-Utah Lake International Airport',
            ],
            [
                'iata_code' => 'PWK',
                'name' => 'Chicago Executive Airport',
                'iata_code_name' => 'PWK - Chicago Executive Airport',
            ],
            [
                'iata_code' => 'PWM',
                'name' => 'Portland International Jetport',
                'iata_code_name' => 'PWM - Portland International Jetport',
            ],
            [
                'iata_code' => 'PWT',
                'name' => 'Bremerton National Airport',
                'iata_code_name' => 'PWT - Bremerton National Airport',
            ],
            [
                'iata_code' => 'RAL',
                'name' => 'Riverside Municipal Airport',
                'iata_code_name' => 'RAL - Riverside Municipal Airport',
            ],
            [
                'iata_code' => 'RAP',
                'name' => 'Rapid City Regional Airport',
                'iata_code_name' => 'RAP - Rapid City Regional Airport',
            ],
            [
                'iata_code' => 'RBL',
                'name' => 'Red Bluff Municipal Airport',
                'iata_code_name' => 'RBL - Red Bluff Municipal Airport',
            ],
            [
                'iata_code' => 'RCA',
                'name' => 'Ellsworth Air Force Base',
                'iata_code_name' => 'RCA - Ellsworth Air Force Base',
            ],
            [
                'iata_code' => 'RDD',
                'name' => 'Redding Municipal Airport',
                'iata_code_name' => 'RDD - Redding Municipal Airport',
            ],
            [
                'iata_code' => 'RDG',
                'name' => 'Reading Regional Airport (Carl A Spaatz Field)',
                'iata_code_name' => 'RDG - Reading Regional Airport (Carl A Spaatz Field)',
            ],
            [
                'iata_code' => 'RDM',
                'name' => 'Roberts Field',
                'iata_code_name' => 'RDM - Roberts Field',
            ],
            [
                'iata_code' => 'RDR',
                'name' => 'Grand Forks Air Force Base',
                'iata_code_name' => 'RDR - Grand Forks Air Force Base',
            ],
            [
                'iata_code' => 'RDU',
                'name' => 'Raleigh Durham International Airport',
                'iata_code_name' => 'RDU - Raleigh Durham International Airport',
            ],
            [
                'iata_code' => 'RFD',
                'name' => 'Chicago Rockford International Airport',
                'iata_code_name' => 'RFD - Chicago Rockford International Airport',
            ],
            [
                'iata_code' => 'RHI',
                'name' => 'Rhinelander Oneida County Airport',
                'iata_code_name' => 'RHI - Rhinelander Oneida County Airport',
            ],
            [
                'iata_code' => 'RIC',
                'name' => 'Richmond International Airport',
                'iata_code_name' => 'RIC - Richmond International Airport',
            ],
            [
                'iata_code' => 'RIL',
                'name' => 'Garfield County Regional Airport',
                'iata_code_name' => 'RIL - Garfield County Regional Airport',
            ],
            [
                'iata_code' => 'RIV',
                'name' => 'March Air Reserve Base',
                'iata_code_name' => 'RIV - March Air Reserve Base',
            ],
            [
                'iata_code' => 'RIW',
                'name' => 'Central Wyoming Regional Airport',
                'iata_code_name' => 'RIW - Central Wyoming Regional Airport',
            ],
            [
                'iata_code' => 'RKD',
                'name' => 'Knox County Regional Airport',
                'iata_code_name' => 'RKD - Knox County Regional Airport',
            ],
            [
                'iata_code' => 'RKS',
                'name' => 'Southwest Wyoming Regional Airport',
                'iata_code_name' => 'RKS - Southwest Wyoming Regional Airport',
            ],
            [
                'iata_code' => 'RME',
                'name' => 'Griffiss International Airport',
                'iata_code_name' => 'RME - Griffiss International Airport',
            ],
            [
                'iata_code' => 'RMG',
                'name' => 'Richard B Russell Airport',
                'iata_code_name' => 'RMG - Richard B Russell Airport',
            ],
            [
                'iata_code' => 'RND',
                'name' => 'Randolph Air Force Base',
                'iata_code_name' => 'RND - Randolph Air Force Base',
            ],
            [
                'iata_code' => 'RNH',
                'name' => 'New Richmond Regional Airport',
                'iata_code_name' => 'RNH - New Richmond Regional Airport',
            ],
            [
                'iata_code' => 'RNO',
                'name' => 'Reno Tahoe International Airport',
                'iata_code_name' => 'RNO - Reno Tahoe International Airport',
            ],
            [
                'iata_code' => 'ROA',
                'name' => 'Roanoke鈥揃lacksburg Regional Airport',
                'iata_code_name' => 'ROA - Roanoke鈥揃lacksburg Regional Airport',
            ],
            [
                'iata_code' => 'ROC',
                'name' => 'Frederick Douglass Greater Rochester International Airport',
                'iata_code_name' => 'ROC - Frederick Douglass Greater Rochester International Airport',
            ],
            [
                'iata_code' => 'ROW',
                'name' => 'Roswell Air Center Airport',
                'iata_code_name' => 'ROW - Roswell Air Center Airport',
            ],
            [
                'iata_code' => 'RSL',
                'name' => 'Russell Municipal Airport',
                'iata_code_name' => 'RSL - Russell Municipal Airport',
            ],
            [
                'iata_code' => 'RST',
                'name' => 'Rochester International Airport',
                'iata_code_name' => 'RST - Rochester International Airport',
            ],
            [
                'iata_code' => 'RSW',
                'name' => 'Southwest Florida International Airport',
                'iata_code_name' => 'RSW - Southwest Florida International Airport',
            ],
            [
                'iata_code' => 'RUT',
                'name' => 'Rutland - Southern Vermont Regional Airport',
                'iata_code_name' => 'RUT - Rutland - Southern Vermont Regional Airport',
            ],
            [
                'iata_code' => 'RVS',
                'name' => 'Tulsa Riverside Airport',
                'iata_code_name' => 'RVS - Tulsa Riverside Airport',
            ],
            [
                'iata_code' => 'RWF',
                'name' => 'Redwood Falls Municipal Airport',
                'iata_code_name' => 'RWF - Redwood Falls Municipal Airport',
            ],
            [
                'iata_code' => 'RWI',
                'name' => 'Rocky Mount Wilson Regional Airport',
                'iata_code_name' => 'RWI - Rocky Mount Wilson Regional Airport',
            ],
            [
                'iata_code' => 'RWL',
                'name' => 'Rawlins Municipal Airport/Harvey Field',
                'iata_code_name' => 'RWL - Rawlins Municipal Airport/Harvey Field',
            ],
            [
                'iata_code' => 'SAC',
                'name' => 'Sacramento Executive Airport',
                'iata_code_name' => 'SAC - Sacramento Executive Airport',
            ],
            [
                'iata_code' => 'SAF',
                'name' => 'Santa Fe Municipal Airport',
                'iata_code_name' => 'SAF - Santa Fe Municipal Airport',
            ],
            [
                'iata_code' => 'SAN',
                'name' => 'San Diego International Airport',
                'iata_code_name' => 'SAN - San Diego International Airport',
            ],
            [
                'iata_code' => 'SAT',
                'name' => 'San Antonio International Airport',
                'iata_code_name' => 'SAT - San Antonio International Airport',
            ],
            [
                'iata_code' => 'SAV',
                'name' => 'Savannah Hilton Head International Airport',
                'iata_code_name' => 'SAV - Savannah Hilton Head International Airport',
            ],
            [
                'iata_code' => 'MQT',
                'name' => 'Marquette/Sawyer International Airport',
                'iata_code_name' => 'MQT - Marquette/Sawyer International Airport',
            ],
            [
                'iata_code' => 'SBA',
                'name' => 'Santa Barbara Municipal Airport',
                'iata_code_name' => 'SBA - Santa Barbara Municipal Airport',
            ],
            [
                'iata_code' => 'SBD',
                'name' => 'San Bernardino International Airport',
                'iata_code_name' => 'SBD - San Bernardino International Airport',
            ],
            [
                'iata_code' => 'SBN',
                'name' => 'South Bend Regional Airport',
                'iata_code_name' => 'SBN - South Bend Regional Airport',
            ],
            [
                'iata_code' => 'SBP',
                'name' => 'San Luis County Regional Airport',
                'iata_code_name' => 'SBP - San Luis County Regional Airport',
            ],
            [
                'iata_code' => 'SBY',
                'name' => 'Salisbury Ocean City Wicomico Regional Airport',
                'iata_code_name' => 'SBY - Salisbury Ocean City Wicomico Regional Airport',
            ],
            [
                'iata_code' => 'SCH',
                'name' => 'Schenectady County Airport',
                'iata_code_name' => 'SCH - Schenectady County Airport',
            ],
            [
                'iata_code' => 'SCK',
                'name' => 'Stockton Metropolitan Airport',
                'iata_code_name' => 'SCK - Stockton Metropolitan Airport',
            ],
            [
                'iata_code' => 'SDF',
                'name' => 'Louisville Muhammad Ali International Airport',
                'iata_code_name' => 'SDF - Louisville Muhammad Ali International Airport',
            ],
            [
                'iata_code' => 'SDM',
                'name' => 'Brown Field Municipal Airport',
                'iata_code_name' => 'SDM - Brown Field Municipal Airport',
            ],
            [
                'iata_code' => 'SDY',
                'name' => 'Sidney - Richland Regional Airport',
                'iata_code_name' => 'SDY - Sidney - Richland Regional Airport',
            ],
            [
                'iata_code' => 'SEA',
                'name' => 'Seattle鈥揟acoma International Airport',
                'iata_code_name' => 'SEA - Seattle鈥揟acoma International Airport',
            ],
            [
                'iata_code' => 'SFB',
                'name' => 'Orlando Sanford International Airport',
                'iata_code_name' => 'SFB - Orlando Sanford International Airport',
            ],
            [
                'iata_code' => 'SFF',
                'name' => 'Felts Field',
                'iata_code_name' => 'SFF - Felts Field',
            ],
            [
                'iata_code' => 'SFO',
                'name' => 'San Francisco International Airport',
                'iata_code_name' => 'SFO - San Francisco International Airport',
            ],
            [
                'iata_code' => 'SGF',
                'name' => 'Springfield Branson National Airport',
                'iata_code_name' => 'SGF - Springfield Branson National Airport',
            ],
            [
                'iata_code' => 'SGH',
                'name' => 'Springfield-Beckley Municipal Airport',
                'iata_code_name' => 'SGH - Springfield-Beckley Municipal Airport',
            ],
            [
                'iata_code' => 'UST',
                'name' => 'Northeast Florida Regional Airport',
                'iata_code_name' => 'UST - Northeast Florida Regional Airport',
            ],
            [
                'iata_code' => 'SGR',
                'name' => 'Sugar Land Regional Airport',
                'iata_code_name' => 'SGR - Sugar Land Regional Airport',
            ],
            [
                'iata_code' => 'SGU',
                'name' => 'St George Regional Airport',
                'iata_code_name' => 'SGU - St George Regional Airport',
            ],
            [
                'iata_code' => 'SHD',
                'name' => 'Shenandoah Valley Regional Airport',
                'iata_code_name' => 'SHD - Shenandoah Valley Regional Airport',
            ],
            [
                'iata_code' => 'SHR',
                'name' => 'Sheridan County Airport',
                'iata_code_name' => 'SHR - Sheridan County Airport',
            ],
            [
                'iata_code' => 'SHV',
                'name' => 'Shreveport Regional Airport',
                'iata_code_name' => 'SHV - Shreveport Regional Airport',
            ],
            [
                'iata_code' => 'SJC',
                'name' => 'Norman Y. Mineta San Jose International Airport',
                'iata_code_name' => 'SJC - Norman Y. Mineta San Jose International Airport',
            ],
            [
                'iata_code' => 'SJT',
                'name' => 'San Angelo Regional Mathis Field',
                'iata_code_name' => 'SJT - San Angelo Regional Mathis Field',
            ],
            [
                'iata_code' => 'SKA',
                'name' => 'Fairchild Air Force Base',
                'iata_code_name' => 'SKA - Fairchild Air Force Base',
            ],
            [
                'iata_code' => 'SKF',
                'name' => 'Lackland Air Force Base',
                'iata_code_name' => 'SKF - Lackland Air Force Base',
            ],
            [
                'iata_code' => 'TSM',
                'name' => 'Taos Regional Airport',
                'iata_code_name' => 'TSM - Taos Regional Airport',
            ],
            [
                'iata_code' => 'SLC',
                'name' => 'Salt Lake City International Airport',
                'iata_code_name' => 'SLC - Salt Lake City International Airport',
            ],
            [
                'iata_code' => 'SLE',
                'name' => 'Salem-Willamette Valley Airport/McNary Field',
                'iata_code_name' => 'SLE - Salem-Willamette Valley Airport/McNary Field',
            ],
            [
                'iata_code' => 'SLK',
                'name' => 'Adirondack Regional Airport',
                'iata_code_name' => 'SLK - Adirondack Regional Airport',
            ],
            [
                'iata_code' => 'SLN',
                'name' => 'Salina Municipal Airport',
                'iata_code_name' => 'SLN - Salina Municipal Airport',
            ],
            [
                'iata_code' => 'SME',
                'name' => 'Lake Cumberland Regional Airport',
                'iata_code_name' => 'SME - Lake Cumberland Regional Airport',
            ],
            [
                'iata_code' => 'SMF',
                'name' => 'Sacramento International Airport',
                'iata_code_name' => 'SMF - Sacramento International Airport',
            ],
            [
                'iata_code' => 'SMN',
                'name' => 'Lemhi County Airport',
                'iata_code_name' => 'SMN - Lemhi County Airport',
            ],
            [
                'iata_code' => 'SMO',
                'name' => 'Santa Monica Municipal Airport',
                'iata_code_name' => 'SMO - Santa Monica Municipal Airport',
            ],
            [
                'iata_code' => 'SMX',
                'name' => 'Santa Maria Public Airport Captain G Allan Hancock Field',
                'iata_code_name' => 'SMX - Santa Maria Public Airport Captain G Allan Hancock Field',
            ],
            [
                'iata_code' => 'SNA',
                'name' => 'John Wayne Orange County International Airport',
                'iata_code_name' => 'SNA - John Wayne Orange County International Airport',
            ],
            [
                'iata_code' => 'SNS',
                'name' => 'Salinas Municipal Airport',
                'iata_code_name' => 'SNS - Salinas Municipal Airport',
            ],
            [
                'iata_code' => 'SNY',
                'name' => 'Sidney Municipal Airport Lloyd W Carr Field',
                'iata_code_name' => 'SNY - Sidney Municipal Airport Lloyd W Carr Field',
            ],
            [
                'iata_code' => 'SOW',
                'name' => 'Show Low Regional Airport',
                'iata_code_name' => 'SOW - Show Low Regional Airport',
            ],
            [
                'iata_code' => 'SPI',
                'name' => 'Abraham Lincoln Capital Airport',
                'iata_code_name' => 'SPI - Abraham Lincoln Capital Airport',
            ],
            [
                'iata_code' => 'SPS',
                'name' => 'Wichita Falls Municipal Airport / Sheppard Air Force Base',
                'iata_code_name' => 'SPS - Wichita Falls Municipal Airport / Sheppard Air Force Base',
            ],
            [
                'iata_code' => 'SQL',
                'name' => 'San Carlos Airport',
                'iata_code_name' => 'SQL - San Carlos Airport',
            ],
            [
                'iata_code' => 'SRQ',
                'name' => 'Sarasota Bradenton International Airport',
                'iata_code_name' => 'SRQ - Sarasota Bradenton International Airport',
            ],
            [
                'iata_code' => 'RUI',
                'name' => 'Sierra Blanca Regional Airport',
                'iata_code_name' => 'RUI - Sierra Blanca Regional Airport',
            ],
            [
                'iata_code' => 'SSC',
                'name' => 'Shaw Air Force Base',
                'iata_code_name' => 'SSC - Shaw Air Force Base',
            ],
            [
                'iata_code' => 'SSF',
                'name' => 'Stinson Municipal Airport',
                'iata_code_name' => 'SSF - Stinson Municipal Airport',
            ],
            [
                'iata_code' => 'SSI',
                'name' => 'St Simons Island Airport',
                'iata_code_name' => 'SSI - St Simons Island Airport',
            ],
            [
                'iata_code' => 'STC',
                'name' => 'Saint Cloud Regional Airport',
                'iata_code_name' => 'STC - Saint Cloud Regional Airport',
            ],
            [
                'iata_code' => 'STJ',
                'name' => 'Rosecrans Memorial Airport',
                'iata_code_name' => 'STJ - Rosecrans Memorial Airport',
            ],
            [
                'iata_code' => 'STL',
                'name' => 'St. Louis Lambert International Airport',
                'iata_code_name' => 'STL - St. Louis Lambert International Airport',
            ],
            [
                'iata_code' => 'STP',
                'name' => 'Saint Paul Downtown Holman Field',
                'iata_code_name' => 'STP - Saint Paul Downtown Holman Field',
            ],
            [
                'iata_code' => 'STS',
                'name' => 'Charles M. Schulz Sonoma County Airport',
                'iata_code_name' => 'STS - Charles M. Schulz Sonoma County Airport',
            ],
            [
                'iata_code' => 'SUN',
                'name' => 'Friedman Memorial Airport',
                'iata_code_name' => 'SUN - Friedman Memorial Airport',
            ],
            [
                'iata_code' => 'SUS',
                'name' => 'Spirit of St Louis Airport',
                'iata_code_name' => 'SUS - Spirit of St Louis Airport',
            ],
            [
                'iata_code' => 'SUU',
                'name' => 'Travis Air Force Base',
                'iata_code_name' => 'SUU - Travis Air Force Base',
            ],
            [
                'iata_code' => 'SUX',
                'name' => 'Sioux Gateway Airport / Brigadier General Bud Day Field',
                'iata_code_name' => 'SUX - Sioux Gateway Airport / Brigadier General Bud Day Field',
            ],
            [
                'iata_code' => 'SVC',
                'name' => 'Grant County Airport',
                'iata_code_name' => 'SVC - Grant County Airport',
            ],
            [
                'iata_code' => 'SVN',
                'name' => 'Hunter Army Air Field',
                'iata_code_name' => 'SVN - Hunter Army Air Field',
            ],
            [
                'iata_code' => 'SWF',
                'name' => 'New York Stewart International Airport',
                'iata_code_name' => 'SWF - New York Stewart International Airport',
            ],
            [
                'iata_code' => 'SWO',
                'name' => 'Stillwater Regional Airport',
                'iata_code_name' => 'SWO - Stillwater Regional Airport',
            ],
            [
                'iata_code' => 'SYR',
                'name' => 'Syracuse Hancock International Airport',
                'iata_code_name' => 'SYR - Syracuse Hancock International Airport',
            ],
            [
                'iata_code' => 'SZL',
                'name' => 'Whiteman Air Force Base',
                'iata_code_name' => 'SZL - Whiteman Air Force Base',
            ],
            [
                'iata_code' => 'TBN',
                'name' => 'Waynesville-St. Robert Regional Airport-Forney Field',
                'iata_code_name' => 'TBN - Waynesville-St. Robert Regional Airport-Forney Field',
            ],
            [
                'iata_code' => 'TCC',
                'name' => 'Tucumcari Municipal Airport',
                'iata_code_name' => 'TCC - Tucumcari Municipal Airport',
            ],
            [
                'iata_code' => 'TCL',
                'name' => 'Tuscaloosa National Airport',
                'iata_code_name' => 'TCL - Tuscaloosa National Airport',
            ],
            [
                'iata_code' => 'TCM',
                'name' => 'McChord Air Force Base',
                'iata_code_name' => 'TCM - McChord Air Force Base',
            ],
            [
                'iata_code' => 'TCS',
                'name' => 'Truth or Consequences Municipal Airport',
                'iata_code_name' => 'TCS - Truth or Consequences Municipal Airport',
            ],
            [
                'iata_code' => 'TEB',
                'name' => 'Teterboro Airport',
                'iata_code_name' => 'TEB - Teterboro Airport',
            ],
            [
                'iata_code' => 'TEX',
                'name' => 'Telluride Regional Airport',
                'iata_code_name' => 'TEX - Telluride Regional Airport',
            ],
            [
                'iata_code' => 'TIK',
                'name' => 'Tinker Air Force Base',
                'iata_code_name' => 'TIK - Tinker Air Force Base',
            ],
            [
                'iata_code' => 'TIW',
                'name' => 'Tacoma Narrows Airport',
                'iata_code_name' => 'TIW - Tacoma Narrows Airport',
            ],
            [
                'iata_code' => 'TIX',
                'name' => 'Space Coast Regional Airport',
                'iata_code_name' => 'TIX - Space Coast Regional Airport',
            ],
            [
                'iata_code' => 'TLH',
                'name' => 'Tallahassee Regional Airport',
                'iata_code_name' => 'TLH - Tallahassee Regional Airport',
            ],
            [
                'iata_code' => 'TMB',
                'name' => 'Miami Executive Airport',
                'iata_code_name' => 'TMB - Miami Executive Airport',
            ],
            [
                'iata_code' => 'TOI',
                'name' => 'Troy Municipal Airport at N Kenneth Campbell Field',
                'iata_code_name' => 'TOI - Troy Municipal Airport at N Kenneth Campbell Field',
            ],
            [
                'iata_code' => 'TOL',
                'name' => 'Eugene F. Kranz Toledo Express Airport',
                'iata_code_name' => 'TOL - Eugene F. Kranz Toledo Express Airport',
            ],
            [
                'iata_code' => 'TOP',
                'name' => 'Philip Billard Municipal Airport',
                'iata_code_name' => 'TOP - Philip Billard Municipal Airport',
            ],
            [
                'iata_code' => 'TPA',
                'name' => 'Tampa International Airport',
                'iata_code_name' => 'TPA - Tampa International Airport',
            ],
            [
                'iata_code' => 'TPH',
                'name' => 'Tonopah Airport',
                'iata_code_name' => 'TPH - Tonopah Airport',
            ],
            [
                'iata_code' => 'TPL',
                'name' => 'Draughon Miller Central Texas Regional Airport',
                'iata_code_name' => 'TPL - Draughon Miller Central Texas Regional Airport',
            ],
            [
                'iata_code' => 'TRI',
                'name' => 'Tri-Cities Regional TN/VA Airport',
                'iata_code_name' => 'TRI - Tri-Cities Regional TN/VA Airport',
            ],
            [
                'iata_code' => 'TKF',
                'name' => 'Truckee Tahoe Airport',
                'iata_code_name' => 'TKF - Truckee Tahoe Airport',
            ],
            [
                'iata_code' => 'TRM',
                'name' => 'Jacqueline Cochran Regional Airport',
                'iata_code_name' => 'TRM - Jacqueline Cochran Regional Airport',
            ],
            [
                'iata_code' => 'TTD',
                'name' => 'Portland Troutdale Airport',
                'iata_code_name' => 'TTD - Portland Troutdale Airport',
            ],
            [
                'iata_code' => 'TTN',
                'name' => 'Trenton Mercer Airport',
                'iata_code_name' => 'TTN - Trenton Mercer Airport',
            ],
            [
                'iata_code' => 'TUL',
                'name' => 'Tulsa International Airport',
                'iata_code_name' => 'TUL - Tulsa International Airport',
            ],
            [
                'iata_code' => 'TUP',
                'name' => 'Tupelo Regional Airport',
                'iata_code_name' => 'TUP - Tupelo Regional Airport',
            ],
            [
                'iata_code' => 'TUS',
                'name' => 'Tucson International Airport / Morris Air National Guard Base',
                'iata_code_name' => 'TUS - Tucson International Airport / Morris Air National Guard Base',
            ],
            [
                'iata_code' => 'TVC',
                'name' => 'Cherry Capital Airport',
                'iata_code_name' => 'TVC - Cherry Capital Airport',
            ],
            [
                'iata_code' => 'TVF',
                'name' => 'Thief River Falls Regional Airport',
                'iata_code_name' => 'TVF - Thief River Falls Regional Airport',
            ],
            [
                'iata_code' => 'TVL',
                'name' => 'Lake Tahoe Airport',
                'iata_code_name' => 'TVL - Lake Tahoe Airport',
            ],
            [
                'iata_code' => 'TWF',
                'name' => 'Joslin Field Magic Valley Regional Airport',
                'iata_code_name' => 'TWF - Joslin Field Magic Valley Regional Airport',
            ],
            [
                'iata_code' => 'TXK',
                'name' => 'Texarkana Regional Airport (Webb Field)',
                'iata_code_name' => 'TXK - Texarkana Regional Airport (Webb Field)',
            ],
            [
                'iata_code' => 'TYR',
                'name' => 'Tyler Pounds Regional Airport',
                'iata_code_name' => 'TYR - Tyler Pounds Regional Airport',
            ],
            [
                'iata_code' => 'TYS',
                'name' => 'McGhee Tyson Airport',
                'iata_code_name' => 'TYS - McGhee Tyson Airport',
            ],
            [
                'iata_code' => 'UIN',
                'name' => 'Quincy Regional Airport Baldwin Field',
                'iata_code_name' => 'UIN - Quincy Regional Airport Baldwin Field',
            ],
            [
                'iata_code' => 'UKI',
                'name' => 'Ukiah Municipal Airport',
                'iata_code_name' => 'UKI - Ukiah Municipal Airport',
            ],
            [
                'iata_code' => 'SCE',
                'name' => 'State College Regional Airport',
                'iata_code_name' => 'SCE - State College Regional Airport',
            ],
            [
                'iata_code' => 'UOX',
                'name' => 'University Oxford Airport',
                'iata_code_name' => 'UOX - University Oxford Airport',
            ],
            [
                'iata_code' => 'HTV',
                'name' => 'Huntsville Regional Airport',
                'iata_code_name' => 'HTV - Huntsville Regional Airport',
            ],
            [
                'iata_code' => 'VAD',
                'name' => 'Moody Air Force Base',
                'iata_code_name' => 'VAD - Moody Air Force Base',
            ],
            [
                'iata_code' => 'VBG',
                'name' => 'Vandenberg Space Force Base',
                'iata_code_name' => 'VBG - Vandenberg Space Force Base',
            ],
            [
                'iata_code' => 'VCT',
                'name' => 'Victoria Regional Airport',
                'iata_code_name' => 'VCT - Victoria Regional Airport',
            ],
            [
                'iata_code' => 'VEL',
                'name' => 'Vernal Regional Airport',
                'iata_code_name' => 'VEL - Vernal Regional Airport',
            ],
            [
                'iata_code' => 'VGT',
                'name' => 'North Las Vegas Metropolitan International Airport',
                'iata_code_name' => 'VGT - North Las Vegas Metropolitan International Airport',
            ],
            [
                'iata_code' => 'VIS',
                'name' => 'Visalia Municipal Airport',
                'iata_code_name' => 'VIS - Visalia Municipal Airport',
            ],
            [
                'iata_code' => 'VLD',
                'name' => 'Valdosta Regional Airport',
                'iata_code_name' => 'VLD - Valdosta Regional Airport',
            ],
            [
                'iata_code' => 'VNY',
                'name' => 'Van Nuys Airport',
                'iata_code_name' => 'VNY - Van Nuys Airport',
            ],
            [
                'iata_code' => 'VOK',
                'name' => 'Volk Field',
                'iata_code_name' => 'VOK - Volk Field',
            ],
            [
                'iata_code' => 'VPS',
                'name' => 'Destin-Fort Walton Beach Airport',
                'iata_code_name' => 'VPS - Destin-Fort Walton Beach Airport',
            ],
            [
                'iata_code' => 'VPZ',
                'name' => 'Porter County Municipal Airport',
                'iata_code_name' => 'VPZ - Porter County Municipal Airport',
            ],
            [
                'iata_code' => 'VQQ',
                'name' => 'Cecil Airport',
                'iata_code_name' => 'VQQ - Cecil Airport',
            ],
            [
                'iata_code' => 'VRB',
                'name' => 'Vero Beach Regional Airport',
                'iata_code_name' => 'VRB - Vero Beach Regional Airport',
            ],
            [
                'iata_code' => 'VTN',
                'name' => 'Miller Field',
                'iata_code_name' => 'VTN - Miller Field',
            ],
            [
                'iata_code' => 'WJF',
                'name' => 'General William J Fox Airfield',
                'iata_code_name' => 'WJF - General William J Fox Airfield',
            ],
            [
                'iata_code' => 'WMC',
                'name' => 'Winnemucca Municipal Airport',
                'iata_code_name' => 'WMC - Winnemucca Municipal Airport',
            ],
            [
                'iata_code' => 'WRB',
                'name' => 'Robins Air Force Base',
                'iata_code_name' => 'WRB - Robins Air Force Base',
            ],
            [
                'iata_code' => 'WRI',
                'name' => 'Mc Guire Air Force Base',
                'iata_code_name' => 'WRI - Mc Guire Air Force Base',
            ],
            [
                'iata_code' => 'WRL',
                'name' => 'Worland Municipal Airport',
                'iata_code_name' => 'WRL - Worland Municipal Airport',
            ],
            [
                'iata_code' => 'WST',
                'name' => 'Westerly State Airport',
                'iata_code_name' => 'WST - Westerly State Airport',
            ],
            [
                'iata_code' => 'WWD',
                'name' => 'Cape May County Airport',
                'iata_code_name' => 'WWD - Cape May County Airport',
            ],
            [
                'iata_code' => 'WWR',
                'name' => 'West Woodward Airport',
                'iata_code_name' => 'WWR - West Woodward Airport',
            ],
            [
                'iata_code' => 'KWY',
                'name' => 'Kiwayu Airport',
                'iata_code_name' => 'KWY - Kiwayu Airport',
            ],
            [
                'iata_code' => 'WYS',
                'name' => 'Yellowstone Airport',
                'iata_code_name' => 'WYS - Yellowstone Airport',
            ],
            [
                'iata_code' => 'XNA',
                'name' => 'Northwest Arkansas National Airport',
                'iata_code_name' => 'XNA - Northwest Arkansas National Airport',
            ],
            [
                'iata_code' => 'XWA',
                'name' => 'Williston Basin International Airport',
                'iata_code_name' => 'XWA - Williston Basin International Airport',
            ],
            [
                'iata_code' => 'YIP',
                'name' => 'Willow Run Airport',
                'iata_code_name' => 'YIP - Willow Run Airport',
            ],
            [
                'iata_code' => 'YKM',
                'name' => 'Yakima Air Terminal McAllister Field',
                'iata_code_name' => 'YKM - Yakima Air Terminal McAllister Field',
            ],
            [
                'iata_code' => 'YKN',
                'name' => 'Chan Gurney Municipal Airport',
                'iata_code_name' => 'YKN - Chan Gurney Municipal Airport',
            ],
            [
                'iata_code' => 'YNG',
                'name' => 'Youngstown Warren Regional Airport',
                'iata_code_name' => 'YNG - Youngstown Warren Regional Airport',
            ],
            [
                'iata_code' => 'ZZV',
                'name' => 'Zanesville Municipal Airport',
                'iata_code_name' => 'ZZV - Zanesville Municipal Airport',
            ],
            [
                'iata_code' => 'BOR',
                'name' => 'Bokeo International Airport',
                'iata_code_name' => 'BOR - Bokeo International Airport',
            ],
            [
                'iata_code' => 'KFZ',
                'name' => 'Kuk毛s International Airport',
                'iata_code_name' => 'KFZ - Kuk毛s International Airport',
            ],
            [
                'iata_code' => 'TIA',
                'name' => 'Tirana International Airport Mother Teresa',
                'iata_code_name' => 'TIA - Tirana International Airport Mother Teresa',
            ],
            [
                'iata_code' => 'BOJ',
                'name' => 'Burgas Airport',
                'iata_code_name' => 'BOJ - Burgas Airport',
            ],
            [
                'iata_code' => 'GOZ',
                'name' => 'Gorna Oryahovitsa Airport',
                'iata_code_name' => 'GOZ - Gorna Oryahovitsa Airport',
            ],
            [
                'iata_code' => 'PDV',
                'name' => 'Plovdiv International Airport',
                'iata_code_name' => 'PDV - Plovdiv International Airport',
            ],
            [
                'iata_code' => 'SOF',
                'name' => 'Sofia Airport',
                'iata_code_name' => 'SOF - Sofia Airport',
            ],
            [
                'iata_code' => 'VAR',
                'name' => 'Varna Airport',
                'iata_code_name' => 'VAR - Varna Airport',
            ],
            [
                'iata_code' => 'ECN',
                'name' => 'Nicosia (Lefko艧a) Ercan International Airport',
                'iata_code_name' => 'ECN - Nicosia (Lefko艧a) Ercan International Airport',
            ],
            [
                'iata_code' => 'GEC',
                'name' => 'Lefkoniko Airport / Ge莽itkale Air Base',
                'iata_code_name' => 'GEC - Lefkoniko Airport / Ge莽itkale Air Base',
            ],
            [
                'iata_code' => 'LCA',
                'name' => 'Larnaca International Airport',
                'iata_code_name' => 'LCA - Larnaca International Airport',
            ],
            [
                'iata_code' => 'PFO',
                'name' => 'Paphos International Airport',
                'iata_code_name' => 'PFO - Paphos International Airport',
            ],
            [
                'iata_code' => 'AKT',
                'name' => 'RAF Akrotiri',
                'iata_code_name' => 'AKT - RAF Akrotiri',
            ],
            [
                'iata_code' => 'DBV',
                'name' => 'Dubrovnik Ru膽er Bo拧kovi膰 Airport',
                'iata_code_name' => 'DBV - Dubrovnik Ru膽er Bo拧kovi膰 Airport',
            ],
            [
                'iata_code' => 'OSI',
                'name' => 'Osijek Airport',
                'iata_code_name' => 'OSI - Osijek Airport',
            ],
            [
                'iata_code' => 'PUY',
                'name' => 'Pula Airport',
                'iata_code_name' => 'PUY - Pula Airport',
            ],
            [
                'iata_code' => 'RJK',
                'name' => 'Rijeka Airport',
                'iata_code_name' => 'RJK - Rijeka Airport',
            ],
            [
                'iata_code' => 'BWK',
                'name' => 'Bra膷 Airport',
                'iata_code_name' => 'BWK - Bra膷 Airport',
            ],
            [
                'iata_code' => 'SPU',
                'name' => 'Split Airport',
                'iata_code_name' => 'SPU - Split Airport',
            ],
            [
                'iata_code' => 'ZAG',
                'name' => 'Zagreb Franjo Tu膽man International Airport',
                'iata_code_name' => 'ZAG - Zagreb Franjo Tu膽man International Airport',
            ],
            [
                'iata_code' => 'ZAD',
                'name' => 'Zadar Airport',
                'iata_code_name' => 'ZAD - Zadar Airport',
            ],
            [
                'iata_code' => 'ABC',
                'name' => 'Albacete Airport / Los Llanos Air Base',
                'iata_code_name' => 'ABC - Albacete Airport / Los Llanos Air Base',
            ],
            [
                'iata_code' => 'ALC',
                'name' => 'Alicante-Elche Miguel Hern谩ndez Airport',
                'iata_code_name' => 'ALC - Alicante-Elche Miguel Hern谩ndez Airport',
            ],
            [
                'iata_code' => 'LEI',
                'name' => 'Almer铆a Airport',
                'iata_code_name' => 'LEI - Almer铆a Airport',
            ],
            [
                'iata_code' => 'OVD',
                'name' => 'Asturias Airport',
                'iata_code_name' => 'OVD - Asturias Airport',
            ],
            [
                'iata_code' => 'ODB',
                'name' => 'C贸rdoba Airport',
                'iata_code_name' => 'ODB - C贸rdoba Airport',
            ],
            [
                'iata_code' => 'BIO',
                'name' => 'Bilbao Airport',
                'iata_code_name' => 'BIO - Bilbao Airport',
            ],
            [
                'iata_code' => 'RGS',
                'name' => 'Burgos Airport',
                'iata_code_name' => 'RGS - Burgos Airport',
            ],
            [
                'iata_code' => 'BCN',
                'name' => 'Josep Tarradellas Barcelona-El Prat Airport',
                'iata_code_name' => 'BCN - Josep Tarradellas Barcelona-El Prat Airport',
            ],
            [
                'iata_code' => 'BJZ',
                'name' => 'Badajoz Airport',
                'iata_code_name' => 'BJZ - Badajoz Airport',
            ],
            [
                'iata_code' => 'CDT',
                'name' => 'Castell贸n-Costa Azahar Airport',
                'iata_code_name' => 'CDT - Castell贸n-Costa Azahar Airport',
            ],
            [
                'iata_code' => 'LCG',
                'name' => 'A Coru帽a Airport',
                'iata_code_name' => 'LCG - A Coru帽a Airport',
            ],
            [
                'iata_code' => 'ILD',
                'name' => 'Lleida-Alguaire Airport',
                'iata_code_name' => 'ILD - Lleida-Alguaire Airport',
            ],
            [
                'iata_code' => 'GRO',
                'name' => 'Girona-Costa Brava Airport',
                'iata_code_name' => 'GRO - Girona-Costa Brava Airport',
            ],
            [
                'iata_code' => 'GRX',
                'name' => 'F.G.L. Airport Granada-Ja茅n Airport',
                'iata_code_name' => 'GRX - F.G.L. Airport Granada-Ja茅n Airport',
            ],
            [
                'iata_code' => 'IBZ',
                'name' => 'Ibiza Airport',
                'iata_code_name' => 'IBZ - Ibiza Airport',
            ],
            [
                'iata_code' => 'XRY',
                'name' => 'Jerez Airport',
                'iata_code_name' => 'XRY - Jerez Airport',
            ],
            [
                'iata_code' => 'LEN',
                'name' => 'Le贸n Int\'l Airport',
                'iata_code_name' => 'LEN - Le贸n Int\'l Airport',
            ],
            [
                'iata_code' => 'RJL',
                'name' => 'Logro帽o-Agoncillo Airport',
                'iata_code_name' => 'RJL - Logro帽o-Agoncillo Airport',
            ],
            [
                'iata_code' => 'MAD',
                'name' => 'Adolfo Su谩rez Madrid鈥揃arajas Airport',
                'iata_code_name' => 'MAD - Adolfo Su谩rez Madrid鈥揃arajas Airport',
            ],
            [
                'iata_code' => 'AGP',
                'name' => 'M谩laga-Costa del Sol Airport',
                'iata_code_name' => 'AGP - M谩laga-Costa del Sol Airport',
            ],
            [
                'iata_code' => 'MAH',
                'name' => 'Menorca Airport',
                'iata_code_name' => 'MAH - Menorca Airport',
            ],
            [
                'iata_code' => 'RMU',
                'name' => 'Regi贸n de Murcia International Airport',
                'iata_code_name' => 'RMU - Regi贸n de Murcia International Airport',
            ],
            [
                'iata_code' => 'OZP',
                'name' => 'Moron Air Base',
                'iata_code_name' => 'OZP - Moron Air Base',
            ],
            [
                'iata_code' => 'PMI',
                'name' => 'Palma de Mallorca Airport',
                'iata_code_name' => 'PMI - Palma de Mallorca Airport',
            ],
            [
                'iata_code' => 'PNA',
                'name' => 'Pamplona Airport',
                'iata_code_name' => 'PNA - Pamplona Airport',
            ],
            [
                'iata_code' => 'CQM',
                'name' => 'Ciudad Real International Airport',
                'iata_code_name' => 'CQM - Ciudad Real International Airport',
            ],
            [
                'iata_code' => 'REU',
                'name' => 'Reus Airport',
                'iata_code_name' => 'REU - Reus Airport',
            ],
            [
                'iata_code' => 'ROZ',
                'name' => 'Rota Naval Station Airport',
                'iata_code_name' => 'ROZ - Rota Naval Station Airport',
            ],
            [
                'iata_code' => 'SLM',
                'name' => 'Salamanca Airport',
                'iata_code_name' => 'SLM - Salamanca Airport',
            ],
            [
                'iata_code' => 'EAS',
                'name' => 'San Sebasti谩n Airport',
                'iata_code_name' => 'EAS - San Sebasti谩n Airport',
            ],
            [
                'iata_code' => 'SCQ',
                'name' => 'Santiago-Rosal铆a de Castro Airport',
                'iata_code_name' => 'SCQ - Santiago-Rosal铆a de Castro Airport',
            ],
            [
                'iata_code' => 'TEV',
                'name' => 'Teruel Airport',
                'iata_code_name' => 'TEV - Teruel Airport',
            ],
            [
                'iata_code' => 'TOJ',
                'name' => 'Madrid鈥揟orrej贸n Airport / Torrej贸n Air Base',
                'iata_code_name' => 'TOJ - Madrid鈥揟orrej贸n Airport / Torrej贸n Air Base',
            ],
            [
                'iata_code' => 'VLC',
                'name' => 'Valencia Airport',
                'iata_code_name' => 'VLC - Valencia Airport',
            ],
            [
                'iata_code' => 'VLL',
                'name' => 'Valladolid Airport',
                'iata_code_name' => 'VLL - Valladolid Airport',
            ],
            [
                'iata_code' => 'VIT',
                'name' => 'Vitoria Airport',
                'iata_code_name' => 'VIT - Vitoria Airport',
            ],
            [
                'iata_code' => 'VGO',
                'name' => 'Vigo Airport',
                'iata_code_name' => 'VGO - Vigo Airport',
            ],
            [
                'iata_code' => 'SDR',
                'name' => 'Seve Ballesteros-Santander Airport',
                'iata_code_name' => 'SDR - Seve Ballesteros-Santander Airport',
            ],
            [
                'iata_code' => 'ZAZ',
                'name' => 'Zaragoza Airport',
                'iata_code_name' => 'ZAZ - Zaragoza Airport',
            ],
            [
                'iata_code' => 'SVQ',
                'name' => 'Sevilla Airport',
                'iata_code_name' => 'SVQ - Sevilla Airport',
            ],
            [
                'iata_code' => 'CQF',
                'name' => 'Calais Marck Airport',
                'iata_code_name' => 'CQF - Calais Marck Airport',
            ],
            [
                'iata_code' => 'LTQ',
                'name' => 'Le Touquet-C么te d\'Opale Airport',
                'iata_code_name' => 'LTQ - Le Touquet-C么te d\'Opale Airport',
            ],
            [
                'iata_code' => 'AGF',
                'name' => 'Agen La Garenne airport',
                'iata_code_name' => 'AGF - Agen La Garenne airport',
            ],
            [
                'iata_code' => 'BOD',
                'name' => 'Bordeaux鈥揗茅rignac Airport',
                'iata_code_name' => 'BOD - Bordeaux鈥揗茅rignac Airport',
            ],
            [
                'iata_code' => 'EGC',
                'name' => 'Bergerac Dordogne-P茅rigord airport',
                'iata_code_name' => 'EGC - Bergerac Dordogne-P茅rigord airport',
            ],
            [
                'iata_code' => 'CNG',
                'name' => 'Cognac-Ch芒teaubernard (BA 709) Air Base',
                'iata_code_name' => 'CNG - Cognac-Ch芒teaubernard (BA 709) Air Base',
            ],
            [
                'iata_code' => 'LRH',
                'name' => 'La Rochelle 脦le de R茅 Airport',
                'iata_code_name' => 'LRH - La Rochelle 脦le de R茅 Airport',
            ],
            [
                'iata_code' => 'PIS',
                'name' => 'Poitiers-Biard Airport',
                'iata_code_name' => 'PIS - Poitiers-Biard Airport',
            ],
            [
                'iata_code' => 'MCU',
                'name' => 'Montlu莽on-Gu茅ret Airport',
                'iata_code_name' => 'MCU - Montlu莽on-Gu茅ret Airport',
            ],
            [
                'iata_code' => 'LIG',
                'name' => 'Limoges Airport',
                'iata_code_name' => 'LIG - Limoges Airport',
            ],
            [
                'iata_code' => 'NIT',
                'name' => 'Niort - Marais Poitevin Airport',
                'iata_code_name' => 'NIT - Niort - Marais Poitevin Airport',
            ],
            [
                'iata_code' => 'TLS',
                'name' => 'Toulouse-Blagnac Airport',
                'iata_code_name' => 'TLS - Toulouse-Blagnac Airport',
            ],
            [
                'iata_code' => 'PUF',
                'name' => 'Pau Pyr茅n茅es Airport',
                'iata_code_name' => 'PUF - Pau Pyr茅n茅es Airport',
            ],
            [
                'iata_code' => 'LDE',
                'name' => 'Tarbes-Lourdes-Pyr茅n茅es Airport',
                'iata_code_name' => 'LDE - Tarbes-Lourdes-Pyr茅n茅es Airport',
            ],
            [
                'iata_code' => 'ANG',
                'name' => 'Angoul锚me Brie-Champniers airport',
                'iata_code_name' => 'ANG - Angoul锚me Brie-Champniers airport',
            ],
            [
                'iata_code' => 'PGX',
                'name' => 'P茅rigueux-Bassillac Airport',
                'iata_code_name' => 'PGX - P茅rigueux-Bassillac Airport',
            ],
            [
                'iata_code' => 'BIQ',
                'name' => 'Biarritz Pays Basque airport',
                'iata_code_name' => 'BIQ - Biarritz Pays Basque airport',
            ],
            [
                'iata_code' => 'ZAO',
                'name' => 'Cahors Lalbenque airport',
                'iata_code_name' => 'ZAO - Cahors Lalbenque airport',
            ],
            [
                'iata_code' => 'LBI',
                'name' => 'Albi Le Sequestre airport',
                'iata_code_name' => 'LBI - Albi Le Sequestre airport',
            ],
            [
                'iata_code' => 'DCM',
                'name' => 'Castres Mazamet Airport',
                'iata_code_name' => 'DCM - Castres Mazamet Airport',
            ],
            [
                'iata_code' => 'RDZ',
                'name' => 'Rodez鈥揂veyron Airport',
                'iata_code_name' => 'RDZ - Rodez鈥揂veyron Airport',
            ],
            [
                'iata_code' => 'RYN',
                'name' => 'Royan-M茅dis Airport',
                'iata_code_name' => 'RYN - Royan-M茅dis Airport',
            ],
            [
                'iata_code' => 'RCO',
                'name' => 'Rochefort-Saint-Agnant (BA 721) Airport',
                'iata_code_name' => 'RCO - Rochefort-Saint-Agnant (BA 721) Airport',
            ],
            [
                'iata_code' => 'CMR',
                'name' => 'Colmar Houssen airport',
                'iata_code_name' => 'CMR - Colmar Houssen airport',
            ],
            [
                'iata_code' => 'DLE',
                'name' => 'Dole Tavaux Airport',
                'iata_code_name' => 'DLE - Dole Tavaux Airport',
            ],
            [
                'iata_code' => 'OBS',
                'name' => 'Aubenas-South Ard猫che Airport',
                'iata_code_name' => 'OBS - Aubenas-South Ard猫che Airport',
            ],
            [
                'iata_code' => 'ETZ',
                'name' => 'Metz-Nancy-Lorraine Airport',
                'iata_code_name' => 'ETZ - Metz-Nancy-Lorraine Airport',
            ],
            [
                'iata_code' => 'ANE',
                'name' => 'Angers Marc茅 airport',
                'iata_code_name' => 'ANE - Angers Marc茅 airport',
            ],
            [
                'iata_code' => 'BIA',
                'name' => 'Bastia Poretta airport',
                'iata_code_name' => 'BIA - Bastia Poretta airport',
            ],
            [
                'iata_code' => 'CLY',
                'name' => 'Calvi Sainte Catherine Airport',
                'iata_code_name' => 'CLY - Calvi Sainte Catherine Airport',
            ],
            [
                'iata_code' => 'FSC',
                'name' => 'Figari Sud-Corse Airport',
                'iata_code_name' => 'FSC - Figari Sud-Corse Airport',
            ],
            [
                'iata_code' => 'AJA',
                'name' => 'Ajaccio Napol茅on Bonaparte airport',
                'iata_code_name' => 'AJA - Ajaccio Napol茅on Bonaparte airport',
            ],
            [
                'iata_code' => 'SOZ',
                'name' => 'Solenzara (BA 126) Air Base',
                'iata_code_name' => 'SOZ - Solenzara (BA 126) Air Base',
            ],
            [
                'iata_code' => 'AUF',
                'name' => 'Auxerre Branches airport',
                'iata_code_name' => 'AUF - Auxerre Branches airport',
            ],
            [
                'iata_code' => 'CMF',
                'name' => 'Chamb茅ry Aix les Bains airport',
                'iata_code_name' => 'CMF - Chamb茅ry Aix les Bains airport',
            ],
            [
                'iata_code' => 'CFE',
                'name' => 'Clermont-Ferrand Auvergne airport',
                'iata_code_name' => 'CFE - Clermont-Ferrand Auvergne airport',
            ],
            [
                'iata_code' => 'BOU',
                'name' => 'Bourges airport',
                'iata_code_name' => 'BOU - Bourges airport',
            ],
            [
                'iata_code' => 'LYS',
                'name' => 'Lyon Saint-Exup茅ry Airport',
                'iata_code_name' => 'LYS - Lyon Saint-Exup茅ry Airport',
            ],
            [
                'iata_code' => 'SYT',
                'name' => 'Saint-Yan Airport',
                'iata_code_name' => 'SYT - Saint-Yan Airport',
            ],
            [
                'iata_code' => 'RNE',
                'name' => 'Roanne-Renaison Airport',
                'iata_code_name' => 'RNE - Roanne-Renaison Airport',
            ],
            [
                'iata_code' => 'NCY',
                'name' => 'Annecy Meythet airport',
                'iata_code_name' => 'NCY - Annecy Meythet airport',
            ],
            [
                'iata_code' => 'GNB',
                'name' => 'Grenoble Alpes Is猫re Airport',
                'iata_code_name' => 'GNB - Grenoble Alpes Is猫re Airport',
            ],
            [
                'iata_code' => 'VAF',
                'name' => 'Valence-Chabeuil Airport',
                'iata_code_name' => 'VAF - Valence-Chabeuil Airport',
            ],
            [
                'iata_code' => 'VHY',
                'name' => 'Vichy-Charmeil Airport',
                'iata_code_name' => 'VHY - Vichy-Charmeil Airport',
            ],
            [
                'iata_code' => 'AUR',
                'name' => 'Aurillac airport',
                'iata_code_name' => 'AUR - Aurillac airport',
            ],
            [
                'iata_code' => 'CHR',
                'name' => 'Ch芒teauroux D茅ols airport',
                'iata_code_name' => 'CHR - Ch芒teauroux D茅ols airport',
            ],
            [
                'iata_code' => 'LYN',
                'name' => 'Lyon Bron Airport',
                'iata_code_name' => 'LYN - Lyon Bron Airport',
            ],
            [
                'iata_code' => 'CEQ',
                'name' => 'Cannes Mandelieu Airport',
                'iata_code_name' => 'CEQ - Cannes Mandelieu Airport',
            ],
            [
                'iata_code' => 'EBU',
                'name' => 'Saint-脡tienne-Bouth茅on Airport',
                'iata_code_name' => 'EBU - Saint-脡tienne-Bouth茅on Airport',
            ],
            [
                'iata_code' => 'CCF',
                'name' => 'Carcassonne Salvaza Airport',
                'iata_code_name' => 'CCF - Carcassonne Salvaza Airport',
            ],
            [
                'iata_code' => 'MRS',
                'name' => 'Marseille Provence Airport',
                'iata_code_name' => 'MRS - Marseille Provence Airport',
            ],
            [
                'iata_code' => 'NCE',
                'name' => 'Nice-C么te d\'Azur Airport',
                'iata_code_name' => 'NCE - Nice-C么te d\'Azur Airport',
            ],
            [
                'iata_code' => 'PGF',
                'name' => 'Perpignan-Rivesaltes (Llaban猫re) Airport',
                'iata_code_name' => 'PGF - Perpignan-Rivesaltes (Llaban猫re) Airport',
            ],
            [
                'iata_code' => 'CTT',
                'name' => 'Le Castellet Airport',
                'iata_code_name' => 'CTT - Le Castellet Airport',
            ],
            [
                'iata_code' => 'MPL',
                'name' => 'Montpellier-M茅diterran茅e Airport',
                'iata_code_name' => 'MPL - Montpellier-M茅diterran茅e Airport',
            ],
            [
                'iata_code' => 'BZR',
                'name' => 'B茅ziers Vias airport',
                'iata_code_name' => 'BZR - B茅ziers Vias airport',
            ],
            [
                'iata_code' => 'AVN',
                'name' => 'Avignon Caumont airport',
                'iata_code_name' => 'AVN - Avignon Caumont airport',
            ],
            [
                'iata_code' => 'MEN',
                'name' => 'Mende-Brenoux Airfield',
                'iata_code_name' => 'MEN - Mende-Brenoux Airfield',
            ],
            [
                'iata_code' => 'BVA',
                'name' => 'Beauvais Till茅 airport',
                'iata_code_name' => 'BVA - Beauvais Till茅 airport',
            ],
            [
                'iata_code' => 'EVX',
                'name' => '脡vreux-Fauville (BA 105) Air Base',
                'iata_code_name' => 'EVX - 脡vreux-Fauville (BA 105) Air Base',
            ],
            [
                'iata_code' => 'LEH',
                'name' => 'Le Havre-Octeville Airport',
                'iata_code_name' => 'LEH - Le Havre-Octeville Airport',
            ],
            [
                'iata_code' => 'XCR',
                'name' => 'Chalons Vatry airport',
                'iata_code_name' => 'XCR - Chalons Vatry airport',
            ],
            [
                'iata_code' => 'URO',
                'name' => 'Rouen Vall茅e de Seine Airport',
                'iata_code_name' => 'URO - Rouen Vall茅e de Seine Airport',
            ],
            [
                'iata_code' => 'TUF',
                'name' => 'Tours Val de Loire Airport',
                'iata_code_name' => 'TUF - Tours Val de Loire Airport',
            ],
            [
                'iata_code' => 'LVA',
                'name' => 'Laval-Entrammes Airport',
                'iata_code_name' => 'LVA - Laval-Entrammes Airport',
            ],
            [
                'iata_code' => 'LBG',
                'name' => 'Paris-Le Bourget Airport',
                'iata_code_name' => 'LBG - Paris-Le Bourget Airport',
            ],
            [
                'iata_code' => 'CSF',
                'name' => 'Creil Air Base',
                'iata_code_name' => 'CSF - Creil Air Base',
            ],
            [
                'iata_code' => 'CDG',
                'name' => 'Charles de Gaulle International Airport',
                'iata_code_name' => 'CDG - Charles de Gaulle International Airport',
            ],
            [
                'iata_code' => 'TNF',
                'name' => 'Toussus-le-Noble Airport',
                'iata_code_name' => 'TNF - Toussus-le-Noble Airport',
            ],
            [
                'iata_code' => 'ORY',
                'name' => 'Paris-Orly Airport',
                'iata_code_name' => 'ORY - Paris-Orly Airport',
            ],
            [
                'iata_code' => 'POX',
                'name' => 'Pontoise-Cormeilles Aerodrome',
                'iata_code_name' => 'POX - Pontoise-Cormeilles Aerodrome',
            ],
            [
                'iata_code' => 'VIY',
                'name' => 'V茅lizy-Villacoublay Air Base',
                'iata_code_name' => 'VIY - V茅lizy-Villacoublay Air Base',
            ],
            [
                'iata_code' => 'NVS',
                'name' => 'Nevers-Fourchambault Airport',
                'iata_code_name' => 'NVS - Nevers-Fourchambault Airport',
            ],
            [
                'iata_code' => 'LIL',
                'name' => 'Lille Airport',
                'iata_code_name' => 'LIL - Lille Airport',
            ],
            [
                'iata_code' => 'HZB',
                'name' => 'Merville-Calonne Airport',
                'iata_code_name' => 'HZB - Merville-Calonne Airport',
            ],
            [
                'iata_code' => 'BES',
                'name' => 'Brest Bretagne airport',
                'iata_code_name' => 'BES - Brest Bretagne airport',
            ],
            [
                'iata_code' => 'CER',
                'name' => 'Cherbourg Manche airport',
                'iata_code_name' => 'CER - Cherbourg Manche airport',
            ],
            [
                'iata_code' => 'DNR',
                'name' => 'Dinard Pleurtuit Saint-Malo airport',
                'iata_code_name' => 'DNR - Dinard Pleurtuit Saint-Malo airport',
            ],
            [
                'iata_code' => 'LBY',
                'name' => 'La Baule-Escoublac Airport',
                'iata_code_name' => 'LBY - La Baule-Escoublac Airport',
            ],
            [
                'iata_code' => 'GFR',
                'name' => 'Granville Airport',
                'iata_code_name' => 'GFR - Granville Airport',
            ],
            [
                'iata_code' => 'DOL',
                'name' => 'Deauville Normandie airport',
                'iata_code_name' => 'DOL - Deauville Normandie airport',
            ],
            [
                'iata_code' => 'LRT',
                'name' => 'Lorient South Brittany (Bretagne Sud) Airport',
                'iata_code_name' => 'LRT - Lorient South Brittany (Bretagne Sud) Airport',
            ],
            [
                'iata_code' => 'EDM',
                'name' => 'La Roche-sur-Yon Les Ajoncs Airport',
                'iata_code_name' => 'EDM - La Roche-sur-Yon Les Ajoncs Airport',
            ],
            [
                'iata_code' => 'LDV',
                'name' => 'Landivisiau Air Base',
                'iata_code_name' => 'LDV - Landivisiau Air Base',
            ],
            [
                'iata_code' => 'CFR',
                'name' => 'Caen Carpiquet airport',
                'iata_code_name' => 'CFR - Caen Carpiquet airport',
            ],
            [
                'iata_code' => 'LME',
                'name' => 'Le Mans-Arnage Airport',
                'iata_code_name' => 'LME - Le Mans-Arnage Airport',
            ],
            [
                'iata_code' => 'RNS',
                'name' => 'Rennes-Saint-Jacques Airport',
                'iata_code_name' => 'RNS - Rennes-Saint-Jacques Airport',
            ],
            [
                'iata_code' => 'LAI',
                'name' => 'Lannion Airport',
                'iata_code_name' => 'LAI - Lannion Airport',
            ],
            [
                'iata_code' => 'UIP',
                'name' => 'Quimper-Cornouaille Airport',
                'iata_code_name' => 'UIP - Quimper-Cornouaille Airport',
            ],
            [
                'iata_code' => 'NTE',
                'name' => 'Nantes Atlantique Airport',
                'iata_code_name' => 'NTE - Nantes Atlantique Airport',
            ],
            [
                'iata_code' => 'SBK',
                'name' => 'Saint-Brieuc-Armor Airport',
                'iata_code_name' => 'SBK - Saint-Brieuc-Armor Airport',
            ],
            [
                'iata_code' => 'MXN',
                'name' => 'Morlaix-Ploujean Airport',
                'iata_code_name' => 'MXN - Morlaix-Ploujean Airport',
            ],
            [
                'iata_code' => 'VNE',
                'name' => 'Vannes-Meucon Airport',
                'iata_code_name' => 'VNE - Vannes-Meucon Airport',
            ],
            [
                'iata_code' => 'SNR',
                'name' => 'Saint-Nazaire-Montoir Airport',
                'iata_code_name' => 'SNR - Saint-Nazaire-Montoir Airport',
            ],
            [
                'iata_code' => 'BSL',
                'name' => 'EuroAirport Basel鈥揗ulhouse鈥揊reiburg',
                'iata_code_name' => 'BSL - EuroAirport Basel鈥揗ulhouse鈥揊reiburg',
            ],
            [
                'iata_code' => 'DIJ',
                'name' => 'Dijon Longvic airport',
                'iata_code_name' => 'DIJ - Dijon Longvic airport',
            ],
            [
                'iata_code' => 'EPL',
                'name' => '脡pinal Mirecourt Airport',
                'iata_code_name' => 'EPL - 脡pinal Mirecourt Airport',
            ],
            [
                'iata_code' => 'BVE',
                'name' => 'Brive Souillac airport',
                'iata_code_name' => 'BVE - Brive Souillac airport',
            ],
            [
                'iata_code' => 'ENC',
                'name' => 'Nancy-Essey Airport',
                'iata_code_name' => 'ENC - Nancy-Essey Airport',
            ],
            [
                'iata_code' => 'SXB',
                'name' => 'Strasbourg Airport',
                'iata_code_name' => 'SXB - Strasbourg Airport',
            ],
            [
                'iata_code' => 'TLN',
                'name' => 'Toulon-Hy猫res Airport',
                'iata_code_name' => 'TLN - Toulon-Hy猫res Airport',
            ],
            [
                'iata_code' => 'FNI',
                'name' => 'N卯mes-Arles-Camargue Airport',
                'iata_code_name' => 'FNI - N卯mes-Arles-Camargue Airport',
            ],
            [
                'iata_code' => 'FSP',
                'name' => 'St Pierre Airport',
                'iata_code_name' => 'FSP - St Pierre Airport',
            ],
            [
                'iata_code' => 'PYR',
                'name' => 'Andravida Air Base',
                'iata_code_name' => 'PYR - Andravida Air Base',
            ],
            [
                'iata_code' => 'AXD',
                'name' => 'Alexandroupoli Democritus Airport',
                'iata_code_name' => 'AXD - Alexandroupoli Democritus Airport',
            ],
            [
                'iata_code' => 'ATH',
                'name' => 'Athens Eleftherios Venizelos International Airport',
                'iata_code_name' => 'ATH - Athens Eleftherios Venizelos International Airport',
            ],
            [
                'iata_code' => 'VOL',
                'name' => 'Nea Anchialos National Airport',
                'iata_code_name' => 'VOL - Nea Anchialos National Airport',
            ],
            [
                'iata_code' => 'JKH',
                'name' => 'Chios Island National Airport',
                'iata_code_name' => 'JKH - Chios Island National Airport',
            ],
            [
                'iata_code' => 'IOA',
                'name' => 'Ioannina King Pyrrhus National Airport',
                'iata_code_name' => 'IOA - Ioannina King Pyrrhus National Airport',
            ],
            [
                'iata_code' => 'HER',
                'name' => 'Heraklion International Nikos Kazantzakis Airport',
                'iata_code_name' => 'HER - Heraklion International Nikos Kazantzakis Airport',
            ],
            [
                'iata_code' => 'EFL',
                'name' => 'Kefallinia Airport',
                'iata_code_name' => 'EFL - Kefallinia Airport',
            ],
            [
                'iata_code' => 'KLX',
                'name' => 'Kalamata Airport',
                'iata_code_name' => 'KLX - Kalamata Airport',
            ],
            [
                'iata_code' => 'KGS',
                'name' => 'Kos Airport',
                'iata_code_name' => 'KGS - Kos Airport',
            ],
            [
                'iata_code' => 'AOK',
                'name' => 'Karpathos Airport',
                'iata_code_name' => 'AOK - Karpathos Airport',
            ],
            [
                'iata_code' => 'CFU',
                'name' => 'Corfu Ioannis Kapodistrias International Airport',
                'iata_code_name' => 'CFU - Corfu Ioannis Kapodistrias International Airport',
            ],
            [
                'iata_code' => 'KVA',
                'name' => 'Kavala Alexander the Great International Airport',
                'iata_code_name' => 'KVA - Kavala Alexander the Great International Airport',
            ],
            [
                'iata_code' => 'KZI',
                'name' => 'Kozani National Airport Filippos',
                'iata_code_name' => 'KZI - Kozani National Airport Filippos',
            ],
            [
                'iata_code' => 'JMK',
                'name' => 'Mykonos Island National Airport',
                'iata_code_name' => 'JMK - Mykonos Island National Airport',
            ],
            [
                'iata_code' => 'MJT',
                'name' => 'Mytilene International Airport',
                'iata_code_name' => 'MJT - Mytilene International Airport',
            ],
            [
                'iata_code' => 'PVK',
                'name' => 'Aktion National Airport',
                'iata_code_name' => 'PVK - Aktion National Airport',
            ],
            [
                'iata_code' => 'RHO',
                'name' => 'Diagoras Airport',
                'iata_code_name' => 'RHO - Diagoras Airport',
            ],
            [
                'iata_code' => 'GPA',
                'name' => 'Patras Araxos Agamemnon Airport',
                'iata_code_name' => 'GPA - Patras Araxos Agamemnon Airport',
            ],
            [
                'iata_code' => 'CHQ',
                'name' => 'Chania International Airport',
                'iata_code_name' => 'CHQ - Chania International Airport',
            ],
            [
                'iata_code' => 'JSI',
                'name' => 'Skiathos Island National Airport',
                'iata_code_name' => 'JSI - Skiathos Island National Airport',
            ],
            [
                'iata_code' => 'SMI',
                'name' => 'Samos Airport',
                'iata_code_name' => 'SMI - Samos Airport',
            ],
            [
                'iata_code' => 'JTR',
                'name' => 'Santorini Airport',
                'iata_code_name' => 'JTR - Santorini Airport',
            ],
            [
                'iata_code' => 'JSH',
                'name' => 'Sitia Airport',
                'iata_code_name' => 'JSH - Sitia Airport',
            ],
            [
                'iata_code' => 'SKG',
                'name' => 'Thessaloniki Macedonia International Airport',
                'iata_code_name' => 'SKG - Thessaloniki Macedonia International Airport',
            ],
            [
                'iata_code' => 'ZTH',
                'name' => 'Zakynthos International Airport Dionysios Solomos',
                'iata_code_name' => 'ZTH - Zakynthos International Airport Dionysios Solomos',
            ],
            [
                'iata_code' => 'BUD',
                'name' => 'Budapest Liszt Ferenc International Airport',
                'iata_code_name' => 'BUD - Budapest Liszt Ferenc International Airport',
            ],
            [
                'iata_code' => 'DEB',
                'name' => 'Debrecen International Airport',
                'iata_code_name' => 'DEB - Debrecen International Airport',
            ],
            [
                'iata_code' => 'PEV',
                'name' => 'P茅cs-Pog谩ny Airport',
                'iata_code_name' => 'PEV - P茅cs-Pog谩ny Airport',
            ],
            [
                'iata_code' => 'SOB',
                'name' => 'H茅v铆z鈥揃alaton Airport',
                'iata_code_name' => 'SOB - H茅v铆z鈥揃alaton Airport',
            ],
            [
                'iata_code' => 'CRV',
                'name' => 'Crotone Sant\'Anna Pythagoras Airport',
                'iata_code_name' => 'CRV - Crotone Sant\'Anna Pythagoras Airport',
            ],
            [
                'iata_code' => 'BRI',
                'name' => 'Bari Karol Wojty艂a International Airport',
                'iata_code_name' => 'BRI - Bari Karol Wojty艂a International Airport',
            ],
            [
                'iata_code' => 'FOG',
                'name' => 'Foggia Gino Lisa Airport',
                'iata_code_name' => 'FOG - Foggia Gino Lisa Airport',
            ],
            [
                'iata_code' => 'TAR',
                'name' => 'Taranto-Grottaglie Marcello Arlotta Airport',
                'iata_code_name' => 'TAR - Taranto-Grottaglie Marcello Arlotta Airport',
            ],
            [
                'iata_code' => 'LCC',
                'name' => 'Lecce Galatina Air Base / Galatina Fortunato Cesari Airport',
                'iata_code_name' => 'LCC - Lecce Galatina Air Base / Galatina Fortunato Cesari Airport',
            ],
            [
                'iata_code' => 'PSR',
                'name' => 'Abruzzo Airport',
                'iata_code_name' => 'PSR - Abruzzo Airport',
            ],
            [
                'iata_code' => 'BDS',
                'name' => 'Brindisi Airport',
                'iata_code_name' => 'BDS - Brindisi Airport',
            ],
            [
                'iata_code' => 'SUF',
                'name' => 'Lamezia Terme Sant\'Eufemia International Airport',
                'iata_code_name' => 'SUF - Lamezia Terme Sant\'Eufemia International Airport',
            ],
            [
                'iata_code' => 'CIY',
                'name' => 'Comiso Airport',
                'iata_code_name' => 'CIY - Comiso Airport',
            ],
            [
                'iata_code' => 'CTA',
                'name' => 'Catania-Fontanarossa Airport',
                'iata_code_name' => 'CTA - Catania-Fontanarossa Airport',
            ],
            [
                'iata_code' => 'LMP',
                'name' => 'Lampedusa Airport',
                'iata_code_name' => 'LMP - Lampedusa Airport',
            ],
            [
                'iata_code' => 'PNL',
                'name' => 'Pantelleria Airport',
                'iata_code_name' => 'PNL - Pantelleria Airport',
            ],
            [
                'iata_code' => 'PMO',
                'name' => 'Falcone鈥揃orsellino Airport',
                'iata_code_name' => 'PMO - Falcone鈥揃orsellino Airport',
            ],
            [
                'iata_code' => 'REG',
                'name' => 'Reggio Calabria Airport',
                'iata_code_name' => 'REG - Reggio Calabria Airport',
            ],
            [
                'iata_code' => 'TPS',
                'name' => 'Vincenzo Florio Airport Trapani-Birgi',
                'iata_code_name' => 'TPS - Vincenzo Florio Airport Trapani-Birgi',
            ],
            [
                'iata_code' => 'AHO',
                'name' => 'Alghero-Fertilia Airport',
                'iata_code_name' => 'AHO - Alghero-Fertilia Airport',
            ],
            [
                'iata_code' => 'DCI',
                'name' => 'Decimomannu Air Base',
                'iata_code_name' => 'DCI - Decimomannu Air Base',
            ],
            [
                'iata_code' => 'CAG',
                'name' => 'Cagliari Elmas Airport',
                'iata_code_name' => 'CAG - Cagliari Elmas Airport',
            ],
            [
                'iata_code' => 'OLB',
                'name' => 'Olbia Costa Smeralda Airport',
                'iata_code_name' => 'OLB - Olbia Costa Smeralda Airport',
            ],
            [
                'iata_code' => 'MXP',
                'name' => 'Milan Malpensa International Airport',
                'iata_code_name' => 'MXP - Milan Malpensa International Airport',
            ],
            [
                'iata_code' => 'BGY',
                'name' => 'Milan Bergamo Airport / Antonio Locatelli Air Base',
                'iata_code_name' => 'BGY - Milan Bergamo Airport / Antonio Locatelli Air Base',
            ],
            [
                'iata_code' => 'TRN',
                'name' => 'Turin Airport',
                'iata_code_name' => 'TRN - Turin Airport',
            ],
            [
                'iata_code' => 'GOA',
                'name' => 'Genoa Cristoforo Colombo Airport',
                'iata_code_name' => 'GOA - Genoa Cristoforo Colombo Airport',
            ],
            [
                'iata_code' => 'LIN',
                'name' => 'Milano Linate Airport',
                'iata_code_name' => 'LIN - Milano Linate Airport',
            ],
            [
                'iata_code' => 'PMF',
                'name' => 'Parma Airport',
                'iata_code_name' => 'PMF - Parma Airport',
            ],
            [
                'iata_code' => 'AOT',
                'name' => 'Aosta Corrado Gex Airport',
                'iata_code_name' => 'AOT - Aosta Corrado Gex Airport',
            ],
            [
                'iata_code' => 'CUF',
                'name' => 'Cuneo International Airport',
                'iata_code_name' => 'CUF - Cuneo International Airport',
            ],
            [
                'iata_code' => 'AVB',
                'name' => 'Aviano Air Base',
                'iata_code_name' => 'AVB - Aviano Air Base',
            ],
            [
                'iata_code' => 'BZO',
                'name' => 'Bolzano Airport',
                'iata_code_name' => 'BZO - Bolzano Airport',
            ],
            [
                'iata_code' => 'BLQ',
                'name' => 'Bologna Guglielmo Marconi Airport',
                'iata_code_name' => 'BLQ - Bologna Guglielmo Marconi Airport',
            ],
            [
                'iata_code' => 'TSF',
                'name' => 'Treviso Antonio Canova Airport',
                'iata_code_name' => 'TSF - Treviso Antonio Canova Airport',
            ],
            [
                'iata_code' => 'FRL',
                'name' => 'Forl矛 Luigi Ridolfi Airport',
                'iata_code_name' => 'FRL - Forl矛 Luigi Ridolfi Airport',
            ],
            [
                'iata_code' => 'VBS',
                'name' => 'Brescia Gabriele d\'Annunzio Airport',
                'iata_code_name' => 'VBS - Brescia Gabriele d\'Annunzio Airport',
            ],
            [
                'iata_code' => 'TRS',
                'name' => 'Trieste鈥揊riuli Venezia Giulia Airport',
                'iata_code_name' => 'TRS - Trieste鈥揊riuli Venezia Giulia Airport',
            ],
            [
                'iata_code' => 'RMI',
                'name' => 'Federico Fellini International Airport',
                'iata_code_name' => 'RMI - Federico Fellini International Airport',
            ],
            [
                'iata_code' => 'VRN',
                'name' => 'Verona Villafranca Valerio Catullo Airport',
                'iata_code_name' => 'VRN - Verona Villafranca Valerio Catullo Airport',
            ],
            [
                'iata_code' => 'AOI',
                'name' => 'Marche Airport',
                'iata_code_name' => 'AOI - Marche Airport',
            ],
            [
                'iata_code' => 'VCE',
                'name' => 'Venice Marco Polo Airport',
                'iata_code_name' => 'VCE - Venice Marco Polo Airport',
            ],
            [
                'iata_code' => 'CIA',
                'name' => 'Ciampino鈥揋. B. Pastine International Airport',
                'iata_code_name' => 'CIA - Ciampino鈥揋. B. Pastine International Airport',
            ],
            [
                'iata_code' => 'FCO',
                'name' => 'Rome鈥揊iumicino Leonardo da Vinci International Airport',
                'iata_code_name' => 'FCO - Rome鈥揊iumicino Leonardo da Vinci International Airport',
            ],
            [
                'iata_code' => 'QSR',
                'name' => 'Salerno Costa d\'Amalfi Airport',
                'iata_code_name' => 'QSR - Salerno Costa d\'Amalfi Airport',
            ],
            [
                'iata_code' => 'EBA',
                'name' => 'Marina di Campo Airport',
                'iata_code_name' => 'EBA - Marina di Campo Airport',
            ],
            [
                'iata_code' => 'NAP',
                'name' => 'Naples International Airport',
                'iata_code_name' => 'NAP - Naples International Airport',
            ],
            [
                'iata_code' => 'PSA',
                'name' => 'Pisa International Airport',
                'iata_code_name' => 'PSA - Pisa International Airport',
            ],
            [
                'iata_code' => 'FLR',
                'name' => 'Florence Airport, Peretola',
                'iata_code_name' => 'FLR - Florence Airport, Peretola',
            ],
            [
                'iata_code' => 'GRS',
                'name' => 'Grosseto Corrado Baccarini Air Base / Grosseto Airport',
                'iata_code_name' => 'GRS - Grosseto Corrado Baccarini Air Base / Grosseto Airport',
            ],
            [
                'iata_code' => 'PEG',
                'name' => 'Perugia San Francesco d\'Assisi 鈥?Umbria International Airport',
                'iata_code_name' => 'PEG - Perugia San Francesco d\'Assisi 鈥?Umbria International Airport',
            ],
            [
                'iata_code' => 'LJU',
                'name' => 'Ljubljana Jo啪e Pu膷nik Airport',
                'iata_code_name' => 'LJU - Ljubljana Jo啪e Pu膷nik Airport',
            ],
            [
                'iata_code' => 'MBX',
                'name' => 'Maribor Edvard Rusjan Airport',
                'iata_code_name' => 'MBX - Maribor Edvard Rusjan Airport',
            ],
            [
                'iata_code' => 'POW',
                'name' => 'Portoro啪 Airport',
                'iata_code_name' => 'POW - Portoro啪 Airport',
            ],
            [
                'iata_code' => 'UHE',
                'name' => 'Kunovice Airport',
                'iata_code_name' => 'UHE - Kunovice Airport',
            ],
            [
                'iata_code' => 'KLV',
                'name' => 'Karlovy Vary Airport',
                'iata_code_name' => 'KLV - Karlovy Vary Airport',
            ],
            [
                'iata_code' => 'OSR',
                'name' => 'Ostrava Leos Jan谩膷ek Airport',
                'iata_code_name' => 'OSR - Ostrava Leos Jan谩膷ek Airport',
            ],
            [
                'iata_code' => 'PED',
                'name' => 'Pardubice Airport',
                'iata_code_name' => 'PED - Pardubice Airport',
            ],
            [
                'iata_code' => 'PRV',
                'name' => 'P艡erov Air Base',
                'iata_code_name' => 'PRV - P艡erov Air Base',
            ],
            [
                'iata_code' => 'PRG',
                'name' => 'V谩clav Havel Airport Prague',
                'iata_code_name' => 'PRG - V谩clav Havel Airport Prague',
            ],
            [
                'iata_code' => 'BRQ',
                'name' => 'Brno-Tu艡any Airport',
                'iata_code_name' => 'BRQ - Brno-Tu艡any Airport',
            ],
            [
                'iata_code' => 'VOD',
                'name' => 'Vodochody Airport',
                'iata_code_name' => 'VOD - Vodochody Airport',
            ],
            [
                'iata_code' => 'TLV',
                'name' => 'Ben Gurion International Airport',
                'iata_code_name' => 'TLV - Ben Gurion International Airport',
            ],
            [
                'iata_code' => 'ETM',
                'name' => 'Ramon International Airport',
                'iata_code_name' => 'ETM - Ramon International Airport',
            ],
            [
                'iata_code' => 'HFA',
                'name' => 'Haifa International Airport',
                'iata_code_name' => 'HFA - Haifa International Airport',
            ],
            [
                'iata_code' => 'RPN',
                'name' => 'Rosh Pina Airport',
                'iata_code_name' => 'RPN - Rosh Pina Airport',
            ],
            [
                'iata_code' => 'MTZ',
                'name' => 'Bar Yehuda Airfield',
                'iata_code_name' => 'MTZ - Bar Yehuda Airfield',
            ],
            [
                'iata_code' => 'VTM',
                'name' => 'Nevatim Air Base',
                'iata_code_name' => 'VTM - Nevatim Air Base',
            ],
            [
                'iata_code' => 'MIP',
                'name' => 'Ramon Air Base',
                'iata_code_name' => 'MIP - Ramon Air Base',
            ],
            [
                'iata_code' => 'MLA',
                'name' => 'Malta International Airport',
                'iata_code_name' => 'MLA - Malta International Airport',
            ],
            [
                'iata_code' => 'GRZ',
                'name' => 'Graz Airport',
                'iata_code_name' => 'GRZ - Graz Airport',
            ],
            [
                'iata_code' => 'INN',
                'name' => 'Innsbruck Airport',
                'iata_code_name' => 'INN - Innsbruck Airport',
            ],
            [
                'iata_code' => 'KLU',
                'name' => 'Klagenfurt Airport',
                'iata_code_name' => 'KLU - Klagenfurt Airport',
            ],
            [
                'iata_code' => 'LNZ',
                'name' => 'Linz-H枚rsching Airport / Vogler Air Base',
                'iata_code_name' => 'LNZ - Linz-H枚rsching Airport / Vogler Air Base',
            ],
            [
                'iata_code' => 'SZG',
                'name' => 'Salzburg Airport',
                'iata_code_name' => 'SZG - Salzburg Airport',
            ],
            [
                'iata_code' => 'VIE',
                'name' => 'Vienna International Airport',
                'iata_code_name' => 'VIE - Vienna International Airport',
            ],
            [
                'iata_code' => 'SMA',
                'name' => 'Santa Maria Airport',
                'iata_code_name' => 'SMA - Santa Maria Airport',
            ],
            [
                'iata_code' => 'BGC',
                'name' => 'Bragan莽a Airport',
                'iata_code_name' => 'BGC - Bragan莽a Airport',
            ],
            [
                'iata_code' => 'BYJ',
                'name' => 'Beja Airport / Airbase',
                'iata_code_name' => 'BYJ - Beja Airport / Airbase',
            ],
            [
                'iata_code' => 'CAT',
                'name' => 'Cascais Airport',
                'iata_code_name' => 'CAT - Cascais Airport',
            ],
            [
                'iata_code' => 'FLW',
                'name' => 'Flores Airport',
                'iata_code_name' => 'FLW - Flores Airport',
            ],
            [
                'iata_code' => 'FAO',
                'name' => 'Faro Airport',
                'iata_code_name' => 'FAO - Faro Airport',
            ],
            [
                'iata_code' => 'GRW',
                'name' => 'Graciosa Airport',
                'iata_code_name' => 'GRW - Graciosa Airport',
            ],
            [
                'iata_code' => 'HOR',
                'name' => 'Horta Airport',
                'iata_code_name' => 'HOR - Horta Airport',
            ],
            [
                'iata_code' => 'TER',
                'name' => 'Lajes Airport',
                'iata_code_name' => 'TER - Lajes Airport',
            ],
            [
                'iata_code' => 'FNC',
                'name' => 'Madeira International Airport Cristiano Ronaldo',
                'iata_code_name' => 'FNC - Madeira International Airport Cristiano Ronaldo',
            ],
            [
                'iata_code' => 'PDL',
                'name' => 'Jo茫o Paulo II Airport',
                'iata_code_name' => 'PDL - Jo茫o Paulo II Airport',
            ],
            [
                'iata_code' => 'PIX',
                'name' => 'Pico Airport',
                'iata_code_name' => 'PIX - Pico Airport',
            ],
            [
                'iata_code' => 'PRM',
                'name' => 'Portim茫o Airport',
                'iata_code_name' => 'PRM - Portim茫o Airport',
            ],
            [
                'iata_code' => 'OPO',
                'name' => 'Francisco de S谩 Carneiro Airport',
                'iata_code_name' => 'OPO - Francisco de S谩 Carneiro Airport',
            ],
            [
                'iata_code' => 'PXO',
                'name' => 'Porto Santo Airport',
                'iata_code_name' => 'PXO - Porto Santo Airport',
            ],
            [
                'iata_code' => 'LIS',
                'name' => 'Lisbon Humberto Delgado Airport',
                'iata_code_name' => 'LIS - Lisbon Humberto Delgado Airport',
            ],
            [
                'iata_code' => 'SJZ',
                'name' => 'S茫o Jorge Airport',
                'iata_code_name' => 'SJZ - S茫o Jorge Airport',
            ],
            [
                'iata_code' => 'VRL',
                'name' => 'Vila Real Airport',
                'iata_code_name' => 'VRL - Vila Real Airport',
            ],
            [
                'iata_code' => 'VSE',
                'name' => 'Aerodromo Goncalves Lobato (Viseu Airport)',
                'iata_code_name' => 'VSE - Aerodromo Goncalves Lobato (Viseu Airport)',
            ],
            [
                'iata_code' => 'BNX',
                'name' => 'Banja Luka International Airport',
                'iata_code_name' => 'BNX - Banja Luka International Airport',
            ],
            [
                'iata_code' => 'OMO',
                'name' => 'Mostar International Airport',
                'iata_code_name' => 'OMO - Mostar International Airport',
            ],
            [
                'iata_code' => 'SJJ',
                'name' => 'Sarajevo International Airport',
                'iata_code_name' => 'SJJ - Sarajevo International Airport',
            ],
            [
                'iata_code' => 'TZL',
                'name' => 'Tuzla International Airport',
                'iata_code_name' => 'TZL - Tuzla International Airport',
            ],
            [
                'iata_code' => 'ARW',
                'name' => 'Arad International Airport',
                'iata_code_name' => 'ARW - Arad International Airport',
            ],
            [
                'iata_code' => 'BCM',
                'name' => 'Bac膬u George Enescu International  Airport',
                'iata_code_name' => 'BCM - Bac膬u George Enescu International  Airport',
            ],
            [
                'iata_code' => 'BAY',
                'name' => 'Maramure葯 International Airport',
                'iata_code_name' => 'BAY - Maramure葯 International Airport',
            ],
            [
                'iata_code' => 'BBU',
                'name' => 'Bucharest B膬neasa Aurel Vlaicu International Airport',
                'iata_code_name' => 'BBU - Bucharest B膬neasa Aurel Vlaicu International Airport',
            ],
            [
                'iata_code' => 'GHV',
                'name' => 'Bra葯ov-Ghimbav International Airport',
                'iata_code_name' => 'GHV - Bra葯ov-Ghimbav International Airport',
            ],
            [
                'iata_code' => 'CND',
                'name' => 'Mihail Kog膬lniceanu International Airport',
                'iata_code_name' => 'CND - Mihail Kog膬lniceanu International Airport',
            ],
            [
                'iata_code' => 'CLJ',
                'name' => 'Cluj Avram Iancu International Airport',
                'iata_code_name' => 'CLJ - Cluj Avram Iancu International Airport',
            ],
            [
                'iata_code' => 'CSB',
                'name' => 'Caransebe艧 Airport',
                'iata_code_name' => 'CSB - Caransebe艧 Airport',
            ],
            [
                'iata_code' => 'CRA',
                'name' => 'Craiova International Airport',
                'iata_code_name' => 'CRA - Craiova International Airport',
            ],
            [
                'iata_code' => 'IAS',
                'name' => 'Ia艧i Airport',
                'iata_code_name' => 'IAS - Ia艧i Airport',
            ],
            [
                'iata_code' => 'OMR',
                'name' => 'Oradea International Airport',
                'iata_code_name' => 'OMR - Oradea International Airport',
            ],
            [
                'iata_code' => 'OTP',
                'name' => 'Bucharest Henri Coand膬 International Airport',
                'iata_code_name' => 'OTP - Bucharest Henri Coand膬 International Airport',
            ],
            [
                'iata_code' => 'SBZ',
                'name' => 'Sibiu International Airport',
                'iata_code_name' => 'SBZ - Sibiu International Airport',
            ],
            [
                'iata_code' => 'SUJ',
                'name' => 'Satu Mare International Airport',
                'iata_code_name' => 'SUJ - Satu Mare International Airport',
            ],
            [
                'iata_code' => 'SCV',
                'name' => 'Suceava Stefan cel Mare Airport',
                'iata_code_name' => 'SCV - Suceava Stefan cel Mare Airport',
            ],
            [
                'iata_code' => 'TCE',
                'name' => 'Tulcea Danube Delta Airport',
                'iata_code_name' => 'TCE - Tulcea Danube Delta Airport',
            ],
            [
                'iata_code' => 'TGM',
                'name' => 'T芒rgu Mure艧 Transilvania International Airport',
                'iata_code_name' => 'TGM - T芒rgu Mure艧 Transilvania International Airport',
            ],
            [
                'iata_code' => 'TSR',
                'name' => 'Timi艧oara Traian Vuia Airport',
                'iata_code_name' => 'TSR - Timi艧oara Traian Vuia Airport',
            ],
            [
                'iata_code' => 'GVA',
                'name' => 'Geneva Cointrin International Airport',
                'iata_code_name' => 'GVA - Geneva Cointrin International Airport',
            ],
            [
                'iata_code' => 'SIR',
                'name' => 'Sion Airport',
                'iata_code_name' => 'SIR - Sion Airport',
            ],
            [
                'iata_code' => 'EML',
                'name' => 'Emmen Air Base',
                'iata_code_name' => 'EML - Emmen Air Base',
            ],
            [
                'iata_code' => 'VIP',
                'name' => 'Payerne Air Base',
                'iata_code_name' => 'VIP - Payerne Air Base',
            ],
            [
                'iata_code' => 'LUG',
                'name' => 'Lugano Airport',
                'iata_code_name' => 'LUG - Lugano Airport',
            ],
            [
                'iata_code' => 'BRN',
                'name' => 'Bern Airport',
                'iata_code_name' => 'BRN - Bern Airport',
            ],
            [
                'iata_code' => 'ZRH',
                'name' => 'Z眉rich Airport',
                'iata_code_name' => 'ZRH - Z眉rich Airport',
            ],
            [
                'iata_code' => 'ACH',
                'name' => 'Sankt Gallen Altenrhein Airport',
                'iata_code_name' => 'ACH - Sankt Gallen Altenrhein Airport',
            ],
            [
                'iata_code' => 'SMV',
                'name' => 'Samedan Airport',
                'iata_code_name' => 'SMV - Samedan Airport',
            ],
            [
                'iata_code' => 'ESB',
                'name' => 'Esenbo臒a International Airport',
                'iata_code_name' => 'ESB - Esenbo臒a International Airport',
            ],
            [
                'iata_code' => 'ANK',
                'name' => 'Etimesgut Air Base',
                'iata_code_name' => 'ANK - Etimesgut Air Base',
            ],
            [
                'iata_code' => 'ADA',
                'name' => 'Adana 艦akirpa艧a Airport',
                'iata_code_name' => 'ADA - Adana 艦akirpa艧a Airport',
            ],
            [
                'iata_code' => 'UAB',
                'name' => '陌ncirlik Air Base',
                'iata_code_name' => 'UAB - 陌ncirlik Air Base',
            ],
            [
                'iata_code' => 'AFY',
                'name' => 'Afyon Air Base',
                'iata_code_name' => 'AFY - Afyon Air Base',
            ],
            [
                'iata_code' => 'AYT',
                'name' => 'Antalya International Airport',
                'iata_code_name' => 'AYT - Antalya International Airport',
            ],
            [
                'iata_code' => 'GZT',
                'name' => 'Gaziantep International Airport',
                'iata_code_name' => 'GZT - Gaziantep International Airport',
            ],
            [
                'iata_code' => 'KFS',
                'name' => 'Kastamonu Airport',
                'iata_code_name' => 'KFS - Kastamonu Airport',
            ],
            [
                'iata_code' => 'KYA',
                'name' => 'Konya Airport',
                'iata_code_name' => 'KYA - Konya Airport',
            ],
            [
                'iata_code' => 'ONQ',
                'name' => 'Zonguldak 脟aycuma Airport',
                'iata_code_name' => 'ONQ - Zonguldak 脟aycuma Airport',
            ],
            [
                'iata_code' => 'MLX',
                'name' => 'Malatya Erha莽 Airport',
                'iata_code_name' => 'MLX - Malatya Erha莽 Airport',
            ],
            [
                'iata_code' => 'ASR',
                'name' => 'Kayseri Erkilet Airport',
                'iata_code_name' => 'ASR - Kayseri Erkilet Airport',
            ],
            [
                'iata_code' => 'TJK',
                'name' => 'Tokat Airport',
                'iata_code_name' => 'TJK - Tokat Airport',
            ],
            [
                'iata_code' => 'DNZ',
                'name' => '脟ardak Airport',
                'iata_code_name' => 'DNZ - 脟ardak Airport',
            ],
            [
                'iata_code' => 'ISL',
                'name' => '陌stanbul Atat眉rk Airport',
                'iata_code_name' => 'ISL - 陌stanbul Atat眉rk Airport',
            ],
            [
                'iata_code' => 'BZI',
                'name' => 'Bal谋kesir Airport',
                'iata_code_name' => 'BZI - Bal谋kesir Airport',
            ],
            [
                'iata_code' => 'BDM',
                'name' => 'Band谋rma Airport',
                'iata_code_name' => 'BDM - Band谋rma Airport',
            ],
            [
                'iata_code' => 'CKZ',
                'name' => '脟anakkale Airport',
                'iata_code_name' => 'CKZ - 脟anakkale Airport',
            ],
            [
                'iata_code' => 'ESK',
                'name' => 'Eski艧ehir Air Base',
                'iata_code_name' => 'ESK - Eski艧ehir Air Base',
            ],
            [
                'iata_code' => 'ADB',
                'name' => 'Adnan Menderes International Airport',
                'iata_code_name' => 'ADB - Adnan Menderes International Airport',
            ],
            [
                'iata_code' => 'IGL',
                'name' => '脟i臒li Airbase',
                'iata_code_name' => 'IGL - 脟i臒li Airbase',
            ],
            [
                'iata_code' => 'USQ',
                'name' => 'U艧ak Airport',
                'iata_code_name' => 'USQ - U艧ak Airport',
            ],
            [
                'iata_code' => 'KCO',
                'name' => 'Cengiz Topel Airport',
                'iata_code_name' => 'KCO - Cengiz Topel Airport',
            ],
            [
                'iata_code' => 'YEI',
                'name' => 'Bursa Yeni艧ehir Airport',
                'iata_code_name' => 'YEI - Bursa Yeni艧ehir Airport',
            ],
            [
                'iata_code' => 'DLM',
                'name' => 'Dalaman International Airport',
                'iata_code_name' => 'DLM - Dalaman International Airport',
            ],
            [
                'iata_code' => 'TEQ',
                'name' => 'Tekirda臒 脟orlu Airport',
                'iata_code_name' => 'TEQ - Tekirda臒 脟orlu Airport',
            ],
            [
                'iata_code' => 'AOE',
                'name' => 'Anadolu Airport',
                'iata_code_name' => 'AOE - Anadolu Airport',
            ],
            [
                'iata_code' => 'EZS',
                'name' => 'Elaz谋臒 Airport',
                'iata_code_name' => 'EZS - Elaz谋臒 Airport',
            ],
            [
                'iata_code' => 'OGU',
                'name' => 'Ordu鈥揋iresun Airport',
                'iata_code_name' => 'OGU - Ordu鈥揋iresun Airport',
            ],
            [
                'iata_code' => 'DIY',
                'name' => 'Diyarbak谋r Airport',
                'iata_code_name' => 'DIY - Diyarbak谋r Airport',
            ],
            [
                'iata_code' => 'ERC',
                'name' => 'Erzincan Airport',
                'iata_code_name' => 'ERC - Erzincan Airport',
            ],
            [
                'iata_code' => 'ERZ',
                'name' => 'Erzurum International Airport',
                'iata_code_name' => 'ERZ - Erzurum International Airport',
            ],
            [
                'iata_code' => 'KSY',
                'name' => 'Kars Airport',
                'iata_code_name' => 'KSY - Kars Airport',
            ],
            [
                'iata_code' => 'TZX',
                'name' => 'Trabzon International Airport',
                'iata_code_name' => 'TZX - Trabzon International Airport',
            ],
            [
                'iata_code' => 'VAN',
                'name' => 'Van Ferit Melen Airport',
                'iata_code_name' => 'VAN - Van Ferit Melen Airport',
            ],
            [
                'iata_code' => 'BAL',
                'name' => 'Batman Airport',
                'iata_code_name' => 'BAL - Batman Airport',
            ],
            [
                'iata_code' => 'MSR',
                'name' => 'Mu艧 Airport',
                'iata_code_name' => 'MSR - Mu艧 Airport',
            ],
            [
                'iata_code' => 'SXZ',
                'name' => 'Siirt Airport',
                'iata_code_name' => 'SXZ - Siirt Airport',
            ],
            [
                'iata_code' => 'NOP',
                'name' => 'Sinop Airport',
                'iata_code_name' => 'NOP - Sinop Airport',
            ],
            [
                'iata_code' => 'KCM',
                'name' => 'Kahramanmara艧 Airport',
                'iata_code_name' => 'KCM - Kahramanmara艧 Airport',
            ],
            [
                'iata_code' => 'AJI',
                'name' => 'A臒r谋 Airport',
                'iata_code_name' => 'AJI - A臒r谋 Airport',
            ],
            [
                'iata_code' => 'ADF',
                'name' => 'Ad谋yaman Airport',
                'iata_code_name' => 'ADF - Ad谋yaman Airport',
            ],
            [
                'iata_code' => 'MQM',
                'name' => 'Mardin Airport',
                'iata_code_name' => 'MQM - Mardin Airport',
            ],
            [
                'iata_code' => 'GNY',
                'name' => '艦anl谋urfa GAP Airport',
                'iata_code_name' => 'GNY - 艦anl谋urfa GAP Airport',
            ],
            [
                'iata_code' => 'IGD',
                'name' => 'I臒d谋r Airport',
                'iata_code_name' => 'IGD - I臒d谋r Airport',
            ],
            [
                'iata_code' => 'NKT',
                'name' => '艦谋rnak 艦erafettin El莽i Airport',
                'iata_code_name' => 'NKT - 艦谋rnak 艦erafettin El莽i Airport',
            ],
            [
                'iata_code' => 'YKO',
                'name' => 'Hakkari Y眉ksekova Airport',
                'iata_code_name' => 'YKO - Hakkari Y眉ksekova Airport',
            ],
            [
                'iata_code' => 'HTY',
                'name' => 'Hatay Airport',
                'iata_code_name' => 'HTY - Hatay Airport',
            ],
            [
                'iata_code' => 'COV',
                'name' => '脟ukurova International Airport',
                'iata_code_name' => 'COV - 脟ukurova International Airport',
            ],
            [
                'iata_code' => 'ISE',
                'name' => 'S眉leyman Demirel International Airport',
                'iata_code_name' => 'ISE - S眉leyman Demirel International Airport',
            ],
            [
                'iata_code' => 'EDO',
                'name' => 'Bal谋kesir Koca Seyit Airport',
                'iata_code_name' => 'EDO - Bal谋kesir Koca Seyit Airport',
            ],
            [
                'iata_code' => 'BJV',
                'name' => 'Milas Bodrum International Airport',
                'iata_code_name' => 'BJV - Milas Bodrum International Airport',
            ],
            [
                'iata_code' => 'GZP',
                'name' => 'Gazipa艧a-Alanya Airport',
                'iata_code_name' => 'GZP - Gazipa艧a-Alanya Airport',
            ],
            [
                'iata_code' => 'SZF',
                'name' => 'Samsun-脟ar艧amba Airport',
                'iata_code_name' => 'SZF - Samsun-脟ar艧amba Airport',
            ],
            [
                'iata_code' => 'SAW',
                'name' => 'Istanbul Sabiha G枚k莽en International Airport',
                'iata_code_name' => 'SAW - Istanbul Sabiha G枚k莽en International Airport',
            ],
            [
                'iata_code' => 'IST',
                'name' => '陌stanbul Airport',
                'iata_code_name' => 'IST - 陌stanbul Airport',
            ],
            [
                'iata_code' => 'RZV',
                'name' => 'Rize鈥揂rtvin Airport',
                'iata_code_name' => 'RZV - Rize鈥揂rtvin Airport',
            ],
            [
                'iata_code' => 'BZY',
                'name' => 'B膬l葲i International Airport',
                'iata_code_name' => 'BZY - B膬l葲i International Airport',
            ],
            [
                'iata_code' => 'RMO',
                'name' => 'Chi艧in膬u International Airport',
                'iata_code_name' => 'RMO - Chi艧in膬u International Airport',
            ],
            [
                'iata_code' => 'OHD',
                'name' => 'Ohrid St. Paul the Apostle Airport',
                'iata_code_name' => 'OHD - Ohrid St. Paul the Apostle Airport',
            ],
            [
                'iata_code' => 'SKP',
                'name' => 'Skopje International Airport',
                'iata_code_name' => 'SKP - Skopje International Airport',
            ],
            [
                'iata_code' => 'GIB',
                'name' => 'Gibraltar Airport',
                'iata_code_name' => 'GIB - Gibraltar Airport',
            ],
            [
                'iata_code' => 'BCQ',
                'name' => 'Brak Airport',
                'iata_code_name' => 'BCQ - Brak Airport',
            ],
            [
                'iata_code' => 'BEG',
                'name' => 'Belgrade Nikola Tesla Airport',
                'iata_code_name' => 'BEG - Belgrade Nikola Tesla Airport',
            ],
            [
                'iata_code' => 'BJY',
                'name' => 'Batajnica Air Base',
                'iata_code_name' => 'BJY - Batajnica Air Base',
            ],
            [
                'iata_code' => 'KVO',
                'name' => 'Morava Airport',
                'iata_code_name' => 'KVO - Morava Airport',
            ],
            [
                'iata_code' => 'INI',
                'name' => 'Ni拧 Constantine the Great Airport',
                'iata_code_name' => 'INI - Ni拧 Constantine the Great Airport',
            ],
            [
                'iata_code' => 'TGD',
                'name' => 'Podgorica Airport / Podgorica Golubovci Airbase',
                'iata_code_name' => 'TGD - Podgorica Airport / Podgorica Golubovci Airbase',
            ],
            [
                'iata_code' => 'TIV',
                'name' => 'Tivat Airport',
                'iata_code_name' => 'TIV - Tivat Airport',
            ],
            [
                'iata_code' => 'UZC',
                'name' => 'Ponikve Airport',
                'iata_code_name' => 'UZC - Ponikve Airport',
            ],
            [
                'iata_code' => 'LZG',
                'name' => 'Langzhong Gucheng Airport',
                'iata_code_name' => 'LZG - Langzhong Gucheng Airport',
            ],
            [
                'iata_code' => 'BTS',
                'name' => 'M. R. 艩tef谩nik Airport',
                'iata_code_name' => 'BTS - M. R. 艩tef谩nik Airport',
            ],
            [
                'iata_code' => 'KSC',
                'name' => 'Ko拧ice International Airport',
                'iata_code_name' => 'KSC - Ko拧ice International Airport',
            ],
            [
                'iata_code' => 'PZY',
                'name' => 'Pie拧钮any Airport',
                'iata_code_name' => 'PZY - Pie拧钮any Airport',
            ],
            [
                'iata_code' => 'SLD',
                'name' => 'Slia膷 Airport',
                'iata_code_name' => 'SLD - Slia膷 Airport',
            ],
            [
                'iata_code' => 'TAT',
                'name' => 'Poprad-Tatry Airport',
                'iata_code_name' => 'TAT - Poprad-Tatry Airport',
            ],
            [
                'iata_code' => 'ILZ',
                'name' => '沤ilina-Doln媒 Hri膷ov Airport',
                'iata_code_name' => 'ILZ - 沤ilina-Doln媒 Hri膷ov Airport',
            ],
            [
                'iata_code' => 'GDT',
                'name' => 'JAGS McCartney International Airport',
                'iata_code_name' => 'GDT - JAGS McCartney International Airport',
            ],
            [
                'iata_code' => 'NCA',
                'name' => 'North Caicos Airport',
                'iata_code_name' => 'NCA - North Caicos Airport',
            ],
            [
                'iata_code' => 'PLS',
                'name' => 'Providenciales International Airport',
                'iata_code_name' => 'PLS - Providenciales International Airport',
            ],
            [
                'iata_code' => 'XSC',
                'name' => 'South Caicos Airport',
                'iata_code_name' => 'XSC - South Caicos Airport',
            ],
            [
                'iata_code' => 'BRX',
                'name' => 'Maria Montez International Airport',
                'iata_code_name' => 'BRX - Maria Montez International Airport',
            ],
            [
                'iata_code' => 'CBJ',
                'name' => 'Cabo Rojo Airport',
                'iata_code_name' => 'CBJ - Cabo Rojo Airport',
            ],
            [
                'iata_code' => 'AZS',
                'name' => 'Saman谩 El Catey International Airport',
                'iata_code_name' => 'AZS - Saman谩 El Catey International Airport',
            ],
            [
                'iata_code' => 'JBQ',
                'name' => 'La Isabela International Airport',
                'iata_code_name' => 'JBQ - La Isabela International Airport',
            ],
            [
                'iata_code' => 'LRM',
                'name' => 'Casa De Campo International Airport',
                'iata_code_name' => 'LRM - Casa De Campo International Airport',
            ],
            [
                'iata_code' => 'PUJ',
                'name' => 'Punta Cana International Airport',
                'iata_code_name' => 'PUJ - Punta Cana International Airport',
            ],
            [
                'iata_code' => 'POP',
                'name' => 'Gregorio Luperon International Airport',
                'iata_code_name' => 'POP - Gregorio Luperon International Airport',
            ],
            [
                'iata_code' => 'SDQ',
                'name' => 'Las Am茅ricas International Airport',
                'iata_code_name' => 'SDQ - Las Am茅ricas International Airport',
            ],
            [
                'iata_code' => 'STI',
                'name' => 'Cibao International Airport',
                'iata_code_name' => 'STI - Cibao International Airport',
            ],
            [
                'iata_code' => 'CBV',
                'name' => 'Coban Airport',
                'iata_code_name' => 'CBV - Coban Airport',
            ],
            [
                'iata_code' => 'GUA',
                'name' => 'La Aurora Airport',
                'iata_code_name' => 'GUA - La Aurora Airport',
            ],
            [
                'iata_code' => 'PBR',
                'name' => 'Puerto Barrios Airport',
                'iata_code_name' => 'PBR - Puerto Barrios Airport',
            ],
            [
                'iata_code' => 'RUV',
                'name' => 'Rubelsanto Airport',
                'iata_code_name' => 'RUV - Rubelsanto Airport',
            ],
            [
                'iata_code' => 'RER',
                'name' => 'Retalhuleu Airport',
                'iata_code_name' => 'RER - Retalhuleu Airport',
            ],
            [
                'iata_code' => 'GSJ',
                'name' => 'San Jos茅 Airport',
                'iata_code_name' => 'GSJ - San Jos茅 Airport',
            ],
            [
                'iata_code' => 'FRS',
                'name' => 'Mundo Maya International Airport',
                'iata_code_name' => 'FRS - Mundo Maya International Airport',
            ],
            [
                'iata_code' => 'LCE',
                'name' => 'Goloson International Airport',
                'iata_code_name' => 'LCE - Goloson International Airport',
            ],
            [
                'iata_code' => 'SAP',
                'name' => 'Ram贸n Villeda Morales International Airport',
                'iata_code_name' => 'SAP - Ram贸n Villeda Morales International Airport',
            ],
            [
                'iata_code' => 'GJA',
                'name' => 'La Laguna Airport',
                'iata_code_name' => 'GJA - La Laguna Airport',
            ],
            [
                'iata_code' => 'RTB',
                'name' => 'Juan Manuel G谩lvez International Airport',
                'iata_code_name' => 'RTB - Juan Manuel G谩lvez International Airport',
            ],
            [
                'iata_code' => 'XPL',
                'name' => 'Palmerola International Airport / Jos茅 Enrique Soto Cano Air Base',
                'iata_code_name' => 'XPL - Palmerola International Airport / Jos茅 Enrique Soto Cano Air Base',
            ],
            [
                'iata_code' => 'TEA',
                'name' => 'Tela Airport',
                'iata_code_name' => 'TEA - Tela Airport',
            ],
            [
                'iata_code' => 'TGU',
                'name' => 'Toncont铆n International Airport',
                'iata_code_name' => 'TGU - Toncont铆n International Airport',
            ],
            [
                'iata_code' => 'TJI',
                'name' => 'Trujillo Airport',
                'iata_code_name' => 'TJI - Trujillo Airport',
            ],
            [
                'iata_code' => 'OCJ',
                'name' => 'Ian Fleming International Airport',
                'iata_code_name' => 'OCJ - Ian Fleming International Airport',
            ],
            [
                'iata_code' => 'KIN',
                'name' => 'Norman Manley International Airport',
                'iata_code_name' => 'KIN - Norman Manley International Airport',
            ],
            [
                'iata_code' => 'MBJ',
                'name' => 'Sangster International Airport',
                'iata_code_name' => 'MBJ - Sangster International Airport',
            ],
            [
                'iata_code' => 'POT',
                'name' => 'Ken Jones Airport',
                'iata_code_name' => 'POT - Ken Jones Airport',
            ],
            [
                'iata_code' => 'KTP',
                'name' => 'Tinson Pen Airport',
                'iata_code_name' => 'KTP - Tinson Pen Airport',
            ],
            [
                'iata_code' => 'ACA',
                'name' => 'General Juan N. 脕lvarez International Airport',
                'iata_code_name' => 'ACA - General Juan N. 脕lvarez International Airport',
            ],
            [
                'iata_code' => 'NTR',
                'name' => 'Del Norte International Airport',
                'iata_code_name' => 'NTR - Del Norte International Airport',
            ],
            [
                'iata_code' => 'AGU',
                'name' => 'Jes煤s Ter谩n Peredo International Airport',
                'iata_code_name' => 'AGU - Jes煤s Ter谩n Peredo International Airport',
            ],
            [
                'iata_code' => 'HUX',
                'name' => 'Bah铆as de Huatulco International Airport',
                'iata_code_name' => 'HUX - Bah铆as de Huatulco International Airport',
            ],
            [
                'iata_code' => 'CVJ',
                'name' => 'General Mariano Matamoros International Airport',
                'iata_code_name' => 'CVJ - General Mariano Matamoros International Airport',
            ],
            [
                'iata_code' => 'CME',
                'name' => 'Ciudad del Carmen International Airport',
                'iata_code_name' => 'CME - Ciudad del Carmen International Airport',
            ],
            [
                'iata_code' => 'CUL',
                'name' => 'Bachigualato Federal International Airport',
                'iata_code_name' => 'CUL - Bachigualato Federal International Airport',
            ],
            [
                'iata_code' => 'CTM',
                'name' => 'Chetumal International Airport',
                'iata_code_name' => 'CTM - Chetumal International Airport',
            ],
            [
                'iata_code' => 'CEN',
                'name' => 'Ciudad Obreg贸n International Airport',
                'iata_code_name' => 'CEN - Ciudad Obreg贸n International Airport',
            ],
            [
                'iata_code' => 'CPE',
                'name' => 'Ingeniero Alberto Acu帽a Ongay International Airport',
                'iata_code_name' => 'CPE - Ingeniero Alberto Acu帽a Ongay International Airport',
            ],
            [
                'iata_code' => 'CJS',
                'name' => 'Abraham Gonz谩lez International Airport',
                'iata_code_name' => 'CJS - Abraham Gonz谩lez International Airport',
            ],
            [
                'iata_code' => 'CUU',
                'name' => 'General Roberto Fierro Villalobos International Airport',
                'iata_code_name' => 'CUU - General Roberto Fierro Villalobos International Airport',
            ],
            [
                'iata_code' => 'CVM',
                'name' => 'General Pedro Jose Mendez International Airport',
                'iata_code_name' => 'CVM - General Pedro Jose Mendez International Airport',
            ],
            [
                'iata_code' => 'CYW',
                'name' => 'Captain Rogelio Castillo National Airport',
                'iata_code_name' => 'CYW - Captain Rogelio Castillo National Airport',
            ],
            [
                'iata_code' => 'CZM',
                'name' => 'Cozumel International Airport',
                'iata_code_name' => 'CZM - Cozumel International Airport',
            ],
            [
                'iata_code' => 'DGO',
                'name' => 'General Guadalupe Victoria International Airport',
                'iata_code_name' => 'DGO - General Guadalupe Victoria International Airport',
            ],
            [
                'iata_code' => 'TPQ',
                'name' => 'Amado Nervo National Airport',
                'iata_code_name' => 'TPQ - Amado Nervo National Airport',
            ],
            [
                'iata_code' => 'GDL',
                'name' => 'Guadalajara International Airport',
                'iata_code_name' => 'GDL - Guadalajara International Airport',
            ],
            [
                'iata_code' => 'GYM',
                'name' => 'General Jos茅 Mar铆a Y谩帽ez International Airport',
                'iata_code_name' => 'GYM - General Jos茅 Mar铆a Y谩帽ez International Airport',
            ],
            [
                'iata_code' => 'HMO',
                'name' => 'General Ignacio P. Garcia International Airport',
                'iata_code_name' => 'HMO - General Ignacio P. Garcia International Airport',
            ],
            [
                'iata_code' => 'CLQ',
                'name' => 'Licenciado Miguel de la Madrid International Airport',
                'iata_code_name' => 'CLQ - Licenciado Miguel de la Madrid International Airport',
            ],
            [
                'iata_code' => 'SLW',
                'name' => 'Plan De Guadalupe International Airport',
                'iata_code_name' => 'SLW - Plan De Guadalupe International Airport',
            ],
            [
                'iata_code' => 'IZT',
                'name' => 'General Antonio C谩rdenas Rodr铆guez National Airport / Ixtepec Air Base',
                'iata_code_name' => 'IZT - General Antonio C谩rdenas Rodr铆guez National Airport / Ixtepec Air Base',
            ],
            [
                'iata_code' => 'JAL',
                'name' => 'El Lencero Airport',
                'iata_code_name' => 'JAL - El Lencero Airport',
            ],
            [
                'iata_code' => 'LZC',
                'name' => 'L谩zaro C谩rdenas Airport',
                'iata_code_name' => 'LZC - L谩zaro C谩rdenas Airport',
            ],
            [
                'iata_code' => 'LMM',
                'name' => 'Valle del Fuerte International Airport',
                'iata_code_name' => 'LMM - Valle del Fuerte International Airport',
            ],
            [
                'iata_code' => 'BJX',
                'name' => 'Del Baj铆o International Airport',
                'iata_code_name' => 'BJX - Del Baj铆o International Airport',
            ],
            [
                'iata_code' => 'LAP',
                'name' => 'Manuel M谩rquez de Le贸n International Airport',
                'iata_code_name' => 'LAP - Manuel M谩rquez de Le贸n International Airport',
            ],
            [
                'iata_code' => 'LTO',
                'name' => 'Loreto International Airport',
                'iata_code_name' => 'LTO - Loreto International Airport',
            ],
            [
                'iata_code' => 'MAM',
                'name' => 'General Servando Canales International Airport',
                'iata_code_name' => 'MAM - General Servando Canales International Airport',
            ],
            [
                'iata_code' => 'MID',
                'name' => 'Manuel Crescencio Rej贸n International Airport',
                'iata_code_name' => 'MID - Manuel Crescencio Rej贸n International Airport',
            ],
            [
                'iata_code' => 'MXL',
                'name' => 'General Rodolfo S谩nchez Taboada International Airport',
                'iata_code_name' => 'MXL - General Rodolfo S谩nchez Taboada International Airport',
            ],
            [
                'iata_code' => 'MLM',
                'name' => 'General Francisco J. Mujica International Airport',
                'iata_code_name' => 'MLM - General Francisco J. Mujica International Airport',
            ],
            [
                'iata_code' => 'MTT',
                'name' => 'Minatitl谩n/Coatzacoalcos International Airport',
                'iata_code_name' => 'MTT - Minatitl谩n/Coatzacoalcos International Airport',
            ],
            [
                'iata_code' => 'LOV',
                'name' => 'Monclova International Airport',
                'iata_code_name' => 'LOV - Monclova International Airport',
            ],
            [
                'iata_code' => 'MEX',
                'name' => 'Benito Ju谩rez International Airport',
                'iata_code_name' => 'MEX - Benito Ju谩rez International Airport',
            ],
            [
                'iata_code' => 'MTY',
                'name' => 'Monterrey International Airport',
                'iata_code_name' => 'MTY - Monterrey International Airport',
            ],
            [
                'iata_code' => 'MZT',
                'name' => 'General Rafael Buelna International Airport',
                'iata_code_name' => 'MZT - General Rafael Buelna International Airport',
            ],
            [
                'iata_code' => 'NLD',
                'name' => 'Quetzalc贸atl International Airport',
                'iata_code_name' => 'NLD - Quetzalc贸atl International Airport',
            ],
            [
                'iata_code' => 'OAX',
                'name' => 'Xoxocotl谩n International Airport',
                'iata_code_name' => 'OAX - Xoxocotl谩n International Airport',
            ],
            [
                'iata_code' => 'PAZ',
                'name' => 'El Taj铆n National Airport',
                'iata_code_name' => 'PAZ - El Taj铆n National Airport',
            ],
            [
                'iata_code' => 'PBC',
                'name' => 'Hermanos Serd谩n International Airport',
                'iata_code_name' => 'PBC - Hermanos Serd谩n International Airport',
            ],
            [
                'iata_code' => 'PDS',
                'name' => 'Piedras Negras International Airport',
                'iata_code_name' => 'PDS - Piedras Negras International Airport',
            ],
            [
                'iata_code' => 'UPN',
                'name' => 'Uruapan - Licenciado y General Ignacio Lopez Rayon International Airport',
                'iata_code_name' => 'UPN - Uruapan - Licenciado y General Ignacio Lopez Rayon International Airport',
            ],
            [
                'iata_code' => 'PVR',
                'name' => 'Puerto Vallarta International Airport',
                'iata_code_name' => 'PVR - Puerto Vallarta International Airport',
            ],
            [
                'iata_code' => 'PXM',
                'name' => 'Puerto Escondido International Airport',
                'iata_code_name' => 'PXM - Puerto Escondido International Airport',
            ],
            [
                'iata_code' => 'QRO',
                'name' => 'Quer茅taro Intercontinental Airport',
                'iata_code_name' => 'QRO - Quer茅taro Intercontinental Airport',
            ],
            [
                'iata_code' => 'REX',
                'name' => 'General Lucio Blanco International Airport',
                'iata_code_name' => 'REX - General Lucio Blanco International Airport',
            ],
            [
                'iata_code' => 'SJD',
                'name' => 'Los Cabos International Airport',
                'iata_code_name' => 'SJD - Los Cabos International Airport',
            ],
            [
                'iata_code' => 'NLU',
                'name' => 'General Felipe 脕ngeles International Airport',
                'iata_code_name' => 'NLU - General Felipe 脕ngeles International Airport',
            ],
            [
                'iata_code' => 'SLP',
                'name' => 'Ponciano Arriaga International Airport',
                'iata_code_name' => 'SLP - Ponciano Arriaga International Airport',
            ],
            [
                'iata_code' => 'TRC',
                'name' => 'Francisco Sarabia Tinoco International Airport',
                'iata_code_name' => 'TRC - Francisco Sarabia Tinoco International Airport',
            ],
            [
                'iata_code' => 'TGZ',
                'name' => 'Angel Albino Corzo International Airport',
                'iata_code_name' => 'TGZ - Angel Albino Corzo International Airport',
            ],
            [
                'iata_code' => 'TIJ',
                'name' => 'General Abelardo L. Rodriguez International Airport',
                'iata_code_name' => 'TIJ - General Abelardo L. Rodriguez International Airport',
            ],
            [
                'iata_code' => 'TQO',
                'name' => 'Felipe Carrillo Puerto International Airport',
                'iata_code_name' => 'TQO - Felipe Carrillo Puerto International Airport',
            ],
            [
                'iata_code' => 'TAM',
                'name' => 'General Francisco Javier Mina International Airport',
                'iata_code_name' => 'TAM - General Francisco Javier Mina International Airport',
            ],
            [
                'iata_code' => 'TLC',
                'name' => 'Adolfo L贸pez Mateos International Airport',
                'iata_code_name' => 'TLC - Adolfo L贸pez Mateos International Airport',
            ],
            [
                'iata_code' => 'TAP',
                'name' => 'Tapachula International Airport',
                'iata_code_name' => 'TAP - Tapachula International Airport',
            ],
            [
                'iata_code' => 'CUN',
                'name' => 'Canc煤n International Airport',
                'iata_code_name' => 'CUN - Canc煤n International Airport',
            ],
            [
                'iata_code' => 'VSA',
                'name' => 'Carlos Rovirosa P茅rez International Airport',
                'iata_code_name' => 'VSA - Carlos Rovirosa P茅rez International Airport',
            ],
            [
                'iata_code' => 'VER',
                'name' => 'General Heriberto Jara International Airport',
                'iata_code_name' => 'VER - General Heriberto Jara International Airport',
            ],
            [
                'iata_code' => 'ZCL',
                'name' => 'General Leobardo C. Ruiz International Airport',
                'iata_code_name' => 'ZCL - General Leobardo C. Ruiz International Airport',
            ],
            [
                'iata_code' => 'ZIH',
                'name' => 'Ixtapa-Zihuatanejo International Airport',
                'iata_code_name' => 'ZIH - Ixtapa-Zihuatanejo International Airport',
            ],
            [
                'iata_code' => 'ZLO',
                'name' => 'Playa de Oro International Airport',
                'iata_code_name' => 'ZLO - Playa de Oro International Airport',
            ],
            [
                'iata_code' => 'BEF',
                'name' => 'Bluefields Airport',
                'iata_code_name' => 'BEF - Bluefields Airport',
            ],
            [
                'iata_code' => 'MGA',
                'name' => 'Augusto C. Sandino (Managua) International Airport',
                'iata_code_name' => 'MGA - Augusto C. Sandino (Managua) International Airport',
            ],
            [
                'iata_code' => 'PUZ',
                'name' => 'Puerto Cabezas Airport',
                'iata_code_name' => 'PUZ - Puerto Cabezas Airport',
            ],
            [
                'iata_code' => 'BOC',
                'name' => 'Bocas del Toro International Airport',
                'iata_code_name' => 'BOC - Bocas del Toro International Airport',
            ],
            [
                'iata_code' => 'CTD',
                'name' => 'Alonso Valderrama Airport',
                'iata_code_name' => 'CTD - Alonso Valderrama Airport',
            ],
            [
                'iata_code' => 'CHX',
                'name' => 'Changuinola Captain Manuel Ni帽o International Airport',
                'iata_code_name' => 'CHX - Changuinola Captain Manuel Ni帽o International Airport',
            ],
            [
                'iata_code' => 'DAV',
                'name' => 'Enrique Malek International Airport',
                'iata_code_name' => 'DAV - Enrique Malek International Airport',
            ],
            [
                'iata_code' => 'ONX',
                'name' => 'Enrique Adolfo Jimenez Airport',
                'iata_code_name' => 'ONX - Enrique Adolfo Jimenez Airport',
            ],
            [
                'iata_code' => 'PAC',
                'name' => 'Marcos A. Gelabert International Airport',
                'iata_code_name' => 'PAC - Marcos A. Gelabert International Airport',
            ],
            [
                'iata_code' => 'SYP',
                'name' => 'Ruben Cantu Airport',
                'iata_code_name' => 'SYP - Ruben Cantu Airport',
            ],
            [
                'iata_code' => 'PTY',
                'name' => 'Tocumen International Airport',
                'iata_code_name' => 'PTY - Tocumen International Airport',
            ],
            [
                'iata_code' => 'BAI',
                'name' => 'Buenos Aires Airport',
                'iata_code_name' => 'BAI - Buenos Aires Airport',
            ],
            [
                'iata_code' => 'BCL',
                'name' => 'Barra del Colorado Airport',
                'iata_code_name' => 'BCL - Barra del Colorado Airport',
            ],
            [
                'iata_code' => 'OTR',
                'name' => 'Coto 47 Airport',
                'iata_code_name' => 'OTR - Coto 47 Airport',
            ],
            [
                'iata_code' => 'GLF',
                'name' => 'Golfito Airport',
                'iata_code_name' => 'GLF - Golfito Airport',
            ],
            [
                'iata_code' => 'GPL',
                'name' => 'Guapiles Airport',
                'iata_code_name' => 'GPL - Guapiles Airport',
            ],
            [
                'iata_code' => 'LIR',
                'name' => 'Guanacaste Airport',
                'iata_code_name' => 'LIR - Guanacaste Airport',
            ],
            [
                'iata_code' => 'LSL',
                'name' => 'Los Chiles Airport',
                'iata_code_name' => 'LSL - Los Chiles Airport',
            ],
            [
                'iata_code' => 'LIO',
                'name' => 'Limon International Airport',
                'iata_code_name' => 'LIO - Limon International Airport',
            ],
            [
                'iata_code' => 'NOB',
                'name' => 'Nosara Airport',
                'iata_code_name' => 'NOB - Nosara Airport',
            ],
            [
                'iata_code' => 'SJO',
                'name' => 'Juan Santamar铆a International Airport',
                'iata_code_name' => 'SJO - Juan Santamar铆a International Airport',
            ],
            [
                'iata_code' => 'PJM',
                'name' => 'Puerto Jimenez Airport',
                'iata_code_name' => 'PJM - Puerto Jimenez Airport',
            ],
            [
                'iata_code' => 'PMZ',
                'name' => 'Palmar Sur Airport',
                'iata_code_name' => 'PMZ - Palmar Sur Airport',
            ],
            [
                'iata_code' => 'SYQ',
                'name' => 'Tob铆as Bola帽os International Airport',
                'iata_code_name' => 'SYQ - Tob铆as Bola帽os International Airport',
            ],
            [
                'iata_code' => 'XQP',
                'name' => 'Quepos Managua Airport',
                'iata_code_name' => 'XQP - Quepos Managua Airport',
            ],
            [
                'iata_code' => 'UPL',
                'name' => 'Upala Airport',
                'iata_code_name' => 'UPL - Upala Airport',
            ],
            [
                'iata_code' => 'SAL',
                'name' => 'Monse帽or 脫scar Arnulfo Romero International Airport',
                'iata_code_name' => 'SAL - Monse帽or 脫scar Arnulfo Romero International Airport',
            ],
            [
                'iata_code' => 'ILS',
                'name' => 'Ilopango International Airport',
                'iata_code_name' => 'ILS - Ilopango International Airport',
            ],
            [
                'iata_code' => 'CYA',
                'name' => 'Antoine-Simon International Airport',
                'iata_code_name' => 'CYA - Antoine-Simon International Airport',
            ],
            [
                'iata_code' => 'CAP',
                'name' => 'Cap Haitien International Airport',
                'iata_code_name' => 'CAP - Cap Haitien International Airport',
            ],
            [
                'iata_code' => 'JAK',
                'name' => 'Jacmel Airport',
                'iata_code_name' => 'JAK - Jacmel Airport',
            ],
            [
                'iata_code' => 'JEE',
                'name' => 'J茅r茅mie Airport',
                'iata_code_name' => 'JEE - J茅r茅mie Airport',
            ],
            [
                'iata_code' => 'PAP',
                'name' => 'Toussaint Louverture International Airport',
                'iata_code_name' => 'PAP - Toussaint Louverture International Airport',
            ],
            [
                'iata_code' => 'PAX',
                'name' => 'Port-de-Paix Airport',
                'iata_code_name' => 'PAX - Port-de-Paix Airport',
            ],
            [
                'iata_code' => 'BCA',
                'name' => 'Gustavo Rizo Airport',
                'iata_code_name' => 'BCA - Gustavo Rizo Airport',
            ],
            [
                'iata_code' => 'BYM',
                'name' => 'Carlos Manuel de Cespedes Airport',
                'iata_code_name' => 'BYM - Carlos Manuel de Cespedes Airport',
            ],
            [
                'iata_code' => 'AVI',
                'name' => 'M谩ximo G贸mez Airport',
                'iata_code_name' => 'AVI - M谩ximo G贸mez Airport',
            ],
            [
                'iata_code' => 'CCC',
                'name' => 'Jardines Del Rey Airport',
                'iata_code_name' => 'CCC - Jardines Del Rey Airport',
            ],
            [
                'iata_code' => 'CFG',
                'name' => 'Jaime Gonzalez Airport',
                'iata_code_name' => 'CFG - Jaime Gonzalez Airport',
            ],
            [
                'iata_code' => 'CYO',
                'name' => 'Vilo Acu帽a International Airport',
                'iata_code_name' => 'CYO - Vilo Acu帽a International Airport',
            ],
            [
                'iata_code' => 'CMW',
                'name' => 'Ignacio Agramonte International Airport',
                'iata_code_name' => 'CMW - Ignacio Agramonte International Airport',
            ],
            [
                'iata_code' => 'SCU',
                'name' => 'Antonio Maceo International Airport',
                'iata_code_name' => 'SCU - Antonio Maceo International Airport',
            ],
            [
                'iata_code' => 'NBW',
                'name' => 'Leeward Point Field',
                'iata_code_name' => 'NBW - Leeward Point Field',
            ],
            [
                'iata_code' => 'GAO',
                'name' => 'Mariana Grajales Airport',
                'iata_code_name' => 'GAO - Mariana Grajales Airport',
            ],
            [
                'iata_code' => 'HAV',
                'name' => 'Jos茅 Mart铆 International Airport',
                'iata_code_name' => 'HAV - Jos茅 Mart铆 International Airport',
            ],
            [
                'iata_code' => 'HOG',
                'name' => 'Frank Pais International Airport',
                'iata_code_name' => 'HOG - Frank Pais International Airport',
            ],
            [
                'iata_code' => 'VRO',
                'name' => 'Kawama Airport',
                'iata_code_name' => 'VRO - Kawama Airport',
            ],
            [
                'iata_code' => 'LCL',
                'name' => 'La Coloma Airport',
                'iata_code_name' => 'LCL - La Coloma Airport',
            ],
            [
                'iata_code' => 'MOA',
                'name' => 'Orestes Acosta Airport',
                'iata_code_name' => 'MOA - Orestes Acosta Airport',
            ],
            [
                'iata_code' => 'MZO',
                'name' => 'Sierra Maestra International Airport',
                'iata_code_name' => 'MZO - Sierra Maestra International Airport',
            ],
            [
                'iata_code' => 'GER',
                'name' => 'Rafael Cabrera Airport',
                'iata_code_name' => 'GER - Rafael Cabrera Airport',
            ],
            [
                'iata_code' => 'UPB',
                'name' => 'Playa Baracoa Airport',
                'iata_code_name' => 'UPB - Playa Baracoa Airport',
            ],
            [
                'iata_code' => 'SNU',
                'name' => 'Abel Santamaria Airport',
                'iata_code_name' => 'SNU - Abel Santamaria Airport',
            ],
            [
                'iata_code' => 'SNJ',
                'name' => 'San Juli谩n Air Base',
                'iata_code_name' => 'SNJ - San Juli谩n Air Base',
            ],
            [
                'iata_code' => 'SZJ',
                'name' => 'Siguanea Airport',
                'iata_code_name' => 'SZJ - Siguanea Airport',
            ],
            [
                'iata_code' => 'TND',
                'name' => 'Alberto Delgado Airport',
                'iata_code_name' => 'TND - Alberto Delgado Airport',
            ],
            [
                'iata_code' => 'VRA',
                'name' => 'Juan Gualberto Gomez International Airport',
                'iata_code_name' => 'VRA - Juan Gualberto Gomez International Airport',
            ],
            [
                'iata_code' => 'VTU',
                'name' => 'Hermanos Ameijeiras Airport',
                'iata_code_name' => 'VTU - Hermanos Ameijeiras Airport',
            ],
            [
                'iata_code' => 'CYB',
                'name' => 'Charles Kirkconnell International Airport',
                'iata_code_name' => 'CYB - Charles Kirkconnell International Airport',
            ],
            [
                'iata_code' => 'LYB',
                'name' => 'Edward Bodden Little Cayman Airfield',
                'iata_code_name' => 'LYB - Edward Bodden Little Cayman Airfield',
            ],
            [
                'iata_code' => 'GCM',
                'name' => 'Owen Roberts International Airport',
                'iata_code_name' => 'GCM - Owen Roberts International Airport',
            ],
            [
                'iata_code' => 'MAY',
                'name' => 'Clarence A. Bain Airport',
                'iata_code_name' => 'MAY - Clarence A. Bain Airport',
            ],
            [
                'iata_code' => 'ASD',
                'name' => 'Andros Town Airport',
                'iata_code_name' => 'ASD - Andros Town Airport',
            ],
            [
                'iata_code' => 'TZN',
                'name' => 'Congo Town Airport',
                'iata_code_name' => 'TZN - Congo Town Airport',
            ],
            [
                'iata_code' => 'MHH',
                'name' => 'Leonard M Thompson International Airport',
                'iata_code_name' => 'MHH - Leonard M Thompson International Airport',
            ],
            [
                'iata_code' => 'SAQ',
                'name' => 'San Andros Airport',
                'iata_code_name' => 'SAQ - San Andros Airport',
            ],
            [
                'iata_code' => 'AXP',
                'name' => 'Spring Point Airport',
                'iata_code_name' => 'AXP - Spring Point Airport',
            ],
            [
                'iata_code' => 'TCB',
                'name' => 'Treasure Cay Airport',
                'iata_code_name' => 'TCB - Treasure Cay Airport',
            ],
            [
                'iata_code' => 'CCZ',
                'name' => 'Chub Cay Airport',
                'iata_code_name' => 'CCZ - Chub Cay Airport',
            ],
            [
                'iata_code' => 'GHC',
                'name' => 'Great Harbour Cay Airport',
                'iata_code_name' => 'GHC - Great Harbour Cay Airport',
            ],
            [
                'iata_code' => 'BIM',
                'name' => 'South Bimini Airport',
                'iata_code_name' => 'BIM - South Bimini Airport',
            ],
            [
                'iata_code' => 'ATC',
                'name' => 'Arthur\'s Town Airport',
                'iata_code_name' => 'ATC - Arthur\'s Town Airport',
            ],
            [
                'iata_code' => 'TBI',
                'name' => 'New Bight Airport',
                'iata_code_name' => 'TBI - New Bight Airport',
            ],
            [
                'iata_code' => 'CRI',
                'name' => 'Colonel Hill Airport',
                'iata_code_name' => 'CRI - Colonel Hill Airport',
            ],
            [
                'iata_code' => 'GGT',
                'name' => 'Exuma International Airport',
                'iata_code_name' => 'GGT - Exuma International Airport',
            ],
            [
                'iata_code' => 'ELH',
                'name' => 'North Eleuthera Airport',
                'iata_code_name' => 'ELH - North Eleuthera Airport',
            ],
            [
                'iata_code' => 'GHB',
                'name' => 'Governor\'s Harbour Airport',
                'iata_code_name' => 'GHB - Governor\'s Harbour Airport',
            ],
            [
                'iata_code' => 'NMC',
                'name' => 'Normans Cay Airport',
                'iata_code_name' => 'NMC - Normans Cay Airport',
            ],
            [
                'iata_code' => 'RSD',
                'name' => 'Rock Sound Airport',
                'iata_code_name' => 'RSD - Rock Sound Airport',
            ],
            [
                'iata_code' => 'TYM',
                'name' => 'Staniel Cay Airport',
                'iata_code_name' => 'TYM - Staniel Cay Airport',
            ],
            [
                'iata_code' => 'FPO',
                'name' => 'Grand Bahama International Airport',
                'iata_code_name' => 'FPO - Grand Bahama International Airport',
            ],
            [
                'iata_code' => 'IGA',
                'name' => 'Inagua Airport',
                'iata_code_name' => 'IGA - Inagua Airport',
            ],
            [
                'iata_code' => 'LGI',
                'name' => 'Deadman\'s Cay Airport',
                'iata_code_name' => 'LGI - Deadman\'s Cay Airport',
            ],
            [
                'iata_code' => 'SML',
                'name' => 'Stella Maris Airport',
                'iata_code_name' => 'SML - Stella Maris Airport',
            ],
            [
                'iata_code' => 'MYG',
                'name' => 'Mayaguana Airport',
                'iata_code_name' => 'MYG - Mayaguana Airport',
            ],
            [
                'iata_code' => 'NAS',
                'name' => 'Lynden Pindling International Airport',
                'iata_code_name' => 'NAS - Lynden Pindling International Airport',
            ],
            [
                'iata_code' => 'DCT',
                'name' => 'Duncan Town Airport',
                'iata_code_name' => 'DCT - Duncan Town Airport',
            ],
            [
                'iata_code' => 'ZSA',
                'name' => 'San Salvador Airport',
                'iata_code_name' => 'ZSA - San Salvador Airport',
            ],
            [
                'iata_code' => 'BZE',
                'name' => 'Philip S. W. Goldson International Airport',
                'iata_code_name' => 'BZE - Philip S. W. Goldson International Airport',
            ],
            [
                'iata_code' => 'PLJ',
                'name' => 'Placencia Airport',
                'iata_code_name' => 'PLJ - Placencia Airport',
            ],
            [
                'iata_code' => 'RAR',
                'name' => 'Rarotonga International Airport',
                'iata_code_name' => 'RAR - Rarotonga International Airport',
            ],
            [
                'iata_code' => 'NAN',
                'name' => 'Nadi International Airport',
                'iata_code_name' => 'NAN - Nadi International Airport',
            ],
            [
                'iata_code' => 'SUV',
                'name' => 'Nausori International Airport',
                'iata_code_name' => 'SUV - Nausori International Airport',
            ],
            [
                'iata_code' => 'LBS',
                'name' => 'Labasa Airport',
                'iata_code_name' => 'LBS - Labasa Airport',
            ],
            [
                'iata_code' => 'TBU',
                'name' => 'Fua\'amotu International Airport',
                'iata_code_name' => 'TBU - Fua\'amotu International Airport',
            ],
            [
                'iata_code' => 'HPA',
                'name' => 'Lifuka Island Airport',
                'iata_code_name' => 'HPA - Lifuka Island Airport',
            ],
            [
                'iata_code' => 'VAV',
                'name' => 'Vava\'u International Airport',
                'iata_code_name' => 'VAV - Vava\'u International Airport',
            ],
            [
                'iata_code' => 'FUN',
                'name' => 'Funafuti International Airport',
                'iata_code_name' => 'FUN - Funafuti International Airport',
            ],
            [
                'iata_code' => 'TRW',
                'name' => 'Bonriki International Airport',
                'iata_code_name' => 'TRW - Bonriki International Airport',
            ],
            [
                'iata_code' => 'TBF',
                'name' => 'Tabiteuea North Airport',
                'iata_code_name' => 'TBF - Tabiteuea North Airport',
            ],
            [
                'iata_code' => 'IUE',
                'name' => 'Niue International Airport',
                'iata_code_name' => 'IUE - Niue International Airport',
            ],
            [
                'iata_code' => 'NLH',
                'name' => 'Ninglang Luguhu Airport',
                'iata_code_name' => 'NLH - Ninglang Luguhu Airport',
            ],
            [
                'iata_code' => 'WLS',
                'name' => 'Hihifo Airport',
                'iata_code_name' => 'WLS - Hihifo Airport',
            ],
            [
                'iata_code' => 'PHH',
                'name' => 'Pokhara International Airport',
                'iata_code_name' => 'PHH - Pokhara International Airport',
            ],
            [
                'iata_code' => 'APW',
                'name' => 'Faleolo International Airport',
                'iata_code_name' => 'APW - Faleolo International Airport',
            ],
            [
                'iata_code' => 'PPG',
                'name' => 'Pago Pago International Airport',
                'iata_code_name' => 'PPG - Pago Pago International Airport',
            ],
            [
                'iata_code' => 'PPT',
                'name' => 'Faa\'a International Airport',
                'iata_code_name' => 'PPT - Faa\'a International Airport',
            ],
            [
                'iata_code' => 'RUR',
                'name' => 'Rurutu Airport',
                'iata_code_name' => 'RUR - Rurutu Airport',
            ],
            [
                'iata_code' => 'TUB',
                'name' => 'Tubuai Airport',
                'iata_code_name' => 'TUB - Tubuai Airport',
            ],
            [
                'iata_code' => 'AAA',
                'name' => 'Anaa Airport',
                'iata_code_name' => 'AAA - Anaa Airport',
            ],
            [
                'iata_code' => 'FGU',
                'name' => 'Fangatau Airport',
                'iata_code_name' => 'FGU - Fangatau Airport',
            ],
            [
                'iata_code' => 'TIH',
                'name' => 'Tikehau Airport',
                'iata_code_name' => 'TIH - Tikehau Airport',
            ],
            [
                'iata_code' => 'REA',
                'name' => 'Reao Airport',
                'iata_code_name' => 'REA - Reao Airport',
            ],
            [
                'iata_code' => 'FAV',
                'name' => 'Fakarava Airport',
                'iata_code_name' => 'FAV - Fakarava Airport',
            ],
            [
                'iata_code' => 'XMH',
                'name' => 'Manihi Airport',
                'iata_code_name' => 'XMH - Manihi Airport',
            ],
            [
                'iata_code' => 'GMR',
                'name' => 'Totegegie Airport',
                'iata_code_name' => 'GMR - Totegegie Airport',
            ],
            [
                'iata_code' => 'KKR',
                'name' => 'Kaukura Airport',
                'iata_code_name' => 'KKR - Kaukura Airport',
            ],
            [
                'iata_code' => 'MKP',
                'name' => 'Makemo Airport',
                'iata_code_name' => 'MKP - Makemo Airport',
            ],
            [
                'iata_code' => 'TKP',
                'name' => 'Takapoto Airport',
                'iata_code_name' => 'TKP - Takapoto Airport',
            ],
            [
                'iata_code' => 'AXR',
                'name' => 'Arutua Airport',
                'iata_code_name' => 'AXR - Arutua Airport',
            ],
            [
                'iata_code' => 'MVT',
                'name' => 'Mataiva Airport',
                'iata_code_name' => 'MVT - Mataiva Airport',
            ],
            [
                'iata_code' => 'AHE',
                'name' => 'Ahe Airport',
                'iata_code_name' => 'AHE - Ahe Airport',
            ],
            [
                'iata_code' => 'TKX',
                'name' => 'Takaroa Airport',
                'iata_code_name' => 'TKX - Takaroa Airport',
            ],
            [
                'iata_code' => 'NHV',
                'name' => 'Nuku Hiva Airport',
                'iata_code_name' => 'NHV - Nuku Hiva Airport',
            ],
            [
                'iata_code' => 'AUQ',
                'name' => 'Hiva Oa-Atuona Airport',
                'iata_code_name' => 'AUQ - Hiva Oa-Atuona Airport',
            ],
            [
                'iata_code' => 'BOB',
                'name' => 'Bora Bora Airport',
                'iata_code_name' => 'BOB - Bora Bora Airport',
            ],
            [
                'iata_code' => 'RGI',
                'name' => 'Rangiroa Airport',
                'iata_code_name' => 'RGI - Rangiroa Airport',
            ],
            [
                'iata_code' => 'HUH',
                'name' => 'Huahine-Fare Airport',
                'iata_code_name' => 'HUH - Huahine-Fare Airport',
            ],
            [
                'iata_code' => 'MOZ',
                'name' => 'Moorea Temae Airport',
                'iata_code_name' => 'MOZ - Moorea Temae Airport',
            ],
            [
                'iata_code' => 'HOI',
                'name' => 'Hao Airport',
                'iata_code_name' => 'HOI - Hao Airport',
            ],
            [
                'iata_code' => 'MAU',
                'name' => 'Maupiti Airport',
                'iata_code_name' => 'MAU - Maupiti Airport',
            ],
            [
                'iata_code' => 'RFP',
                'name' => 'Raiatea Airport',
                'iata_code_name' => 'RFP - Raiatea Airport',
            ],
            [
                'iata_code' => 'ZGU',
                'name' => 'Gaua Island Airport',
                'iata_code_name' => 'ZGU - Gaua Island Airport',
            ],
            [
                'iata_code' => 'SON',
                'name' => 'Santo Pekoa International Airport',
                'iata_code_name' => 'SON - Santo Pekoa International Airport',
            ],
            [
                'iata_code' => 'VLI',
                'name' => 'Bauerfield International Airport',
                'iata_code_name' => 'VLI - Bauerfield International Airport',
            ],
            [
                'iata_code' => 'TAH',
                'name' => 'Whitegrass Airport',
                'iata_code_name' => 'TAH - Whitegrass Airport',
            ],
            [
                'iata_code' => 'TGJ',
                'name' => 'Tiga Airport',
                'iata_code_name' => 'TGJ - Tiga Airport',
            ],
            [
                'iata_code' => 'KNQ',
                'name' => 'Kon茅 Airport',
                'iata_code_name' => 'KNQ - Kon茅 Airport',
            ],
            [
                'iata_code' => 'ILP',
                'name' => '脦le des Pins Airport',
                'iata_code_name' => 'ILP - 脦le des Pins Airport',
            ],
            [
                'iata_code' => 'LIF',
                'name' => 'Lifou Airport',
                'iata_code_name' => 'LIF - Lifou Airport',
            ],
            [
                'iata_code' => 'GEA',
                'name' => 'Noum茅a Magenta Airport',
                'iata_code_name' => 'GEA - Noum茅a Magenta Airport',
            ],
            [
                'iata_code' => 'MEE',
                'name' => 'Mar茅 Airport',
                'iata_code_name' => 'MEE - Mar茅 Airport',
            ],
            [
                'iata_code' => 'TOU',
                'name' => 'Touho Airport',
                'iata_code_name' => 'TOU - Touho Airport',
            ],
            [
                'iata_code' => 'UVE',
                'name' => 'Ouv茅a Airport',
                'iata_code_name' => 'UVE - Ouv茅a Airport',
            ],
            [
                'iata_code' => 'NOU',
                'name' => 'La Tontouta International Airport',
                'iata_code_name' => 'NOU - La Tontouta International Airport',
            ],
            [
                'iata_code' => 'AKL',
                'name' => 'Auckland International Airport',
                'iata_code_name' => 'AKL - Auckland International Airport',
            ],
            [
                'iata_code' => 'TUO',
                'name' => 'Taupo Airport',
                'iata_code_name' => 'TUO - Taupo Airport',
            ],
            [
                'iata_code' => 'AMZ',
                'name' => 'Ardmore Airport',
                'iata_code_name' => 'AMZ - Ardmore Airport',
            ],
            [
                'iata_code' => 'CHC',
                'name' => 'Christchurch International Airport',
                'iata_code_name' => 'CHC - Christchurch International Airport',
            ],
            [
                'iata_code' => 'CHT',
                'name' => 'Chatham Islands / Tuuta Airport',
                'iata_code_name' => 'CHT - Chatham Islands / Tuuta Airport',
            ],
            [
                'iata_code' => 'DUD',
                'name' => 'Dunedin International Airport',
                'iata_code_name' => 'DUD - Dunedin International Airport',
            ],
            [
                'iata_code' => 'GIS',
                'name' => 'Gisborne Airport',
                'iata_code_name' => 'GIS - Gisborne Airport',
            ],
            [
                'iata_code' => 'GTN',
                'name' => 'Glentanner Airport',
                'iata_code_name' => 'GTN - Glentanner Airport',
            ],
            [
                'iata_code' => 'HKK',
                'name' => 'Hokitika Airfield',
                'iata_code_name' => 'HKK - Hokitika Airfield',
            ],
            [
                'iata_code' => 'HLZ',
                'name' => 'Hamilton International Airport',
                'iata_code_name' => 'HLZ - Hamilton International Airport',
            ],
            [
                'iata_code' => 'KKE',
                'name' => 'Kerikeri Airport',
                'iata_code_name' => 'KKE - Kerikeri Airport',
            ],
            [
                'iata_code' => 'KAT',
                'name' => 'Kaitaia Airport',
                'iata_code_name' => 'KAT - Kaitaia Airport',
            ],
            [
                'iata_code' => 'ALR',
                'name' => 'Alexandra Aerodrome',
                'iata_code_name' => 'ALR - Alexandra Aerodrome',
            ],
            [
                'iata_code' => 'MON',
                'name' => 'Mount Cook Airport',
                'iata_code_name' => 'MON - Mount Cook Airport',
            ],
            [
                'iata_code' => 'TEU',
                'name' => 'Manapouri Airport',
                'iata_code_name' => 'TEU - Manapouri Airport',
            ],
            [
                'iata_code' => 'MRO',
                'name' => 'Hood Airport',
                'iata_code_name' => 'MRO - Hood Airport',
            ],
            [
                'iata_code' => 'NPL',
                'name' => 'New Plymouth Airport',
                'iata_code_name' => 'NPL - New Plymouth Airport',
            ],
            [
                'iata_code' => 'NPE',
                'name' => 'Hawke\'s Bay Airport',
                'iata_code_name' => 'NPE - Hawke\'s Bay Airport',
            ],
            [
                'iata_code' => 'NSN',
                'name' => 'Nelson Airport',
                'iata_code_name' => 'NSN - Nelson Airport',
            ],
            [
                'iata_code' => 'IVC',
                'name' => 'Invercargill Airport',
                'iata_code_name' => 'IVC - Invercargill Airport',
            ],
            [
                'iata_code' => 'OHA',
                'name' => 'RNZAF Base Ohakea',
                'iata_code_name' => 'OHA - RNZAF Base Ohakea',
            ],
            [
                'iata_code' => 'OAM',
                'name' => 'Oamaru Airport',
                'iata_code_name' => 'OAM - Oamaru Airport',
            ],
            [
                'iata_code' => 'PMR',
                'name' => 'Palmerston North Airport',
                'iata_code_name' => 'PMR - Palmerston North Airport',
            ],
            [
                'iata_code' => 'PPQ',
                'name' => 'Paraparaumu Airport',
                'iata_code_name' => 'PPQ - Paraparaumu Airport',
            ],
            [
                'iata_code' => 'ZQN',
                'name' => 'Queenstown International Airport',
                'iata_code_name' => 'ZQN - Queenstown International Airport',
            ],
            [
                'iata_code' => 'ROT',
                'name' => 'Rotorua Regional Airport',
                'iata_code_name' => 'ROT - Rotorua Regional Airport',
            ],
            [
                'iata_code' => 'TRG',
                'name' => 'Tauranga Airport',
                'iata_code_name' => 'TRG - Tauranga Airport',
            ],
            [
                'iata_code' => 'TIU',
                'name' => 'Timaru Airport',
                'iata_code_name' => 'TIU - Timaru Airport',
            ],
            [
                'iata_code' => 'TWZ',
                'name' => 'Pukaki Airport',
                'iata_code_name' => 'TWZ - Pukaki Airport',
            ],
            [
                'iata_code' => 'BHE',
                'name' => 'Woodbourne Airport',
                'iata_code_name' => 'BHE - Woodbourne Airport',
            ],
            [
                'iata_code' => 'WKA',
                'name' => 'Wanaka Airport',
                'iata_code_name' => 'WKA - Wanaka Airport',
            ],
            [
                'iata_code' => 'WHK',
                'name' => 'Whakatane Airport',
                'iata_code_name' => 'WHK - Whakatane Airport',
            ],
            [
                'iata_code' => 'WLG',
                'name' => 'Wellington International Airport',
                'iata_code_name' => 'WLG - Wellington International Airport',
            ],
            [
                'iata_code' => 'WIR',
                'name' => 'Wairoa Airport',
                'iata_code_name' => 'WIR - Wairoa Airport',
            ],
            [
                'iata_code' => 'WRE',
                'name' => 'Whangarei Airport',
                'iata_code_name' => 'WRE - Whangarei Airport',
            ],
            [
                'iata_code' => 'WSZ',
                'name' => 'Westport Airport',
                'iata_code_name' => 'WSZ - Westport Airport',
            ],
            [
                'iata_code' => 'WAG',
                'name' => 'Wanganui Airport',
                'iata_code_name' => 'WAG - Wanganui Airport',
            ],
            [
                'iata_code' => 'HEA',
                'name' => 'Herat - Khwaja Abdullah Ansari International Airport',
                'iata_code_name' => 'HEA - Herat - Khwaja Abdullah Ansari International Airport',
            ],
            [
                'iata_code' => 'OAI',
                'name' => 'Bagram Airfield',
                'iata_code_name' => 'OAI - Bagram Airfield',
            ],
            [
                'iata_code' => 'JAA',
                'name' => 'Jalalabad Airport',
                'iata_code_name' => 'JAA - Jalalabad Airport',
            ],
            [
                'iata_code' => 'KBL',
                'name' => 'Kabul International Airport',
                'iata_code_name' => 'KBL - Kabul International Airport',
            ],
            [
                'iata_code' => 'KDH',
                'name' => 'Ahmad Shah Baba International Airport / Kandahar Airfield',
                'iata_code_name' => 'KDH - Ahmad Shah Baba International Airport / Kandahar Airfield',
            ],
            [
                'iata_code' => 'KHT',
                'name' => 'Khost International Airport',
                'iata_code_name' => 'KHT - Khost International Airport',
            ],
            [
                'iata_code' => 'MMZ',
                'name' => 'Maymana Zahiraddin Faryabi Airport',
                'iata_code_name' => 'MMZ - Maymana Zahiraddin Faryabi Airport',
            ],
            [
                'iata_code' => 'MZR',
                'name' => 'Mazar-i-Sharif International Airport',
                'iata_code_name' => 'MZR - Mazar-i-Sharif International Airport',
            ],
            [
                'iata_code' => 'UND',
                'name' => 'Kunduz Airport',
                'iata_code_name' => 'UND - Kunduz Airport',
            ],
            [
                'iata_code' => 'BAH',
                'name' => 'Bahrain International Airport',
                'iata_code_name' => 'BAH - Bahrain International Airport',
            ],
            [
                'iata_code' => 'AHB',
                'name' => 'Abha International Airport',
                'iata_code_name' => 'AHB - Abha International Airport',
            ],
            [
                'iata_code' => 'HOF',
                'name' => 'Al-Ahsa International Airport',
                'iata_code_name' => 'HOF - Al-Ahsa International Airport',
            ],
            [
                'iata_code' => 'ULH',
                'name' => 'Majeed Bin Abdulaziz Airport',
                'iata_code_name' => 'ULH - Majeed Bin Abdulaziz Airport',
            ],
            [
                'iata_code' => 'ABT',
                'name' => 'King Saud Bin Abdulaziz (Al Baha) Airport',
                'iata_code_name' => 'ABT - King Saud Bin Abdulaziz (Al Baha) Airport',
            ],
            [
                'iata_code' => 'BHH',
                'name' => 'Bisha Airport',
                'iata_code_name' => 'BHH - Bisha Airport',
            ],
            [
                'iata_code' => 'DMM',
                'name' => 'King Fahd International Airport',
                'iata_code_name' => 'DMM - King Fahd International Airport',
            ],
            [
                'iata_code' => 'DWD',
                'name' => 'King Salman Abdulaziz Airport',
                'iata_code_name' => 'DWD - King Salman Abdulaziz Airport',
            ],
            [
                'iata_code' => 'DHA',
                'name' => 'King Abdulaziz Air Base',
                'iata_code_name' => 'DHA - King Abdulaziz Air Base',
            ],
            [
                'iata_code' => 'GIZ',
                'name' => 'Jizan Regional Airport / King Abdullah bin Abdulaziz Airport',
                'iata_code_name' => 'GIZ - Jizan Regional Airport / King Abdullah bin Abdulaziz Airport',
            ],
            [
                'iata_code' => 'ELQ',
                'name' => 'Gassim Airport',
                'iata_code_name' => 'ELQ - Gassim Airport',
            ],
            [
                'iata_code' => 'URY',
                'name' => 'Gurayat Domestic Airport',
                'iata_code_name' => 'URY - Gurayat Domestic Airport',
            ],
            [
                'iata_code' => 'HAS',
                'name' => 'Ha\'il Airport',
                'iata_code_name' => 'HAS - Ha\'il Airport',
            ],
            [
                'iata_code' => 'QJB',
                'name' => 'Jubail Airport',
                'iata_code_name' => 'QJB - Jubail Airport',
            ],
            [
                'iata_code' => 'JED',
                'name' => 'King Abdulaziz International Airport',
                'iata_code_name' => 'JED - King Abdulaziz International Airport',
            ],
            [
                'iata_code' => 'KMC',
                'name' => 'King Khaled Military City Airport',
                'iata_code_name' => 'KMC - King Khaled Military City Airport',
            ],
            [
                'iata_code' => 'KMX',
                'name' => 'King Khalid Air Base',
                'iata_code_name' => 'KMX - King Khalid Air Base',
            ],
            [
                'iata_code' => 'MED',
                'name' => 'Prince Mohammad Bin Abdulaziz Airport',
                'iata_code_name' => 'MED - Prince Mohammad Bin Abdulaziz Airport',
            ],
            [
                'iata_code' => 'EAM',
                'name' => 'Najran Domestic Airport',
                'iata_code_name' => 'EAM - Najran Domestic Airport',
            ],
            [
                'iata_code' => 'NUM',
                'name' => 'Neom Bay Airport',
                'iata_code_name' => 'NUM - Neom Bay Airport',
            ],
            [
                'iata_code' => 'AQI',
                'name' => 'Al Qaisumah/Hafr Al Batin Airport',
                'iata_code_name' => 'AQI - Al Qaisumah/Hafr Al Batin Airport',
            ],
            [
                'iata_code' => 'AKH',
                'name' => 'Prince Sultan Air Base',
                'iata_code_name' => 'AKH - Prince Sultan Air Base',
            ],
            [
                'iata_code' => 'RAH',
                'name' => 'Rafha Domestic Airport',
                'iata_code_name' => 'RAH - Rafha Domestic Airport',
            ],
            [
                'iata_code' => 'RUH',
                'name' => 'King Khaled International Airport',
                'iata_code_name' => 'RUH - King Khaled International Airport',
            ],
            [
                'iata_code' => 'RAE',
                'name' => 'Arar Domestic Airport',
                'iata_code_name' => 'RAE - Arar Domestic Airport',
            ],
            [
                'iata_code' => 'SHW',
                'name' => 'Sharurah Domestic Airport',
                'iata_code_name' => 'SHW - Sharurah Domestic Airport',
            ],
            [
                'iata_code' => 'AJF',
                'name' => 'Al-Jawf Domestic Airport',
                'iata_code_name' => 'AJF - Al-Jawf Domestic Airport',
            ],
            [
                'iata_code' => 'TUU',
                'name' => 'Tabuk Airport',
                'iata_code_name' => 'TUU - Tabuk Airport',
            ],
            [
                'iata_code' => 'TIF',
                'name' => 'Ta鈥檌f Regional Airport',
                'iata_code_name' => 'TIF - Ta鈥檌f Regional Airport',
            ],
            [
                'iata_code' => 'TUI',
                'name' => 'Turaif Domestic Airport',
                'iata_code_name' => 'TUI - Turaif Domestic Airport',
            ],
            [
                'iata_code' => 'WAE',
                'name' => 'Wadi Al Dawasir Domestic Airport',
                'iata_code_name' => 'WAE - Wadi Al Dawasir Domestic Airport',
            ],
            [
                'iata_code' => 'EJH',
                'name' => 'Al Wajh Domestic Airport',
                'iata_code_name' => 'EJH - Al Wajh Domestic Airport',
            ],
            [
                'iata_code' => 'YNB',
                'name' => 'Prince Abdul Mohsin bin Abdulaziz International Airport / Yanbu Airport',
                'iata_code_name' => 'YNB - Prince Abdul Mohsin bin Abdulaziz International Airport / Yanbu Airport',
            ],
            [
                'iata_code' => 'ABD',
                'name' => 'Abadan Airport',
                'iata_code_name' => 'ABD - Abadan Airport',
            ],
            [
                'iata_code' => 'DEF',
                'name' => 'Dezful Airport',
                'iata_code_name' => 'DEF - Dezful Airport',
            ],
            [
                'iata_code' => 'AKW',
                'name' => 'Aghajari Airport',
                'iata_code_name' => 'AKW - Aghajari Airport',
            ],
            [
                'iata_code' => 'GCH',
                'name' => 'Gachsaran Airport',
                'iata_code_name' => 'GCH - Gachsaran Airport',
            ],
            [
                'iata_code' => 'QMJ',
                'name' => 'Shahid Asiyaee Airport',
                'iata_code_name' => 'QMJ - Shahid Asiyaee Airport',
            ],
            [
                'iata_code' => 'MRX',
                'name' => 'Mahshahr Airport',
                'iata_code_name' => 'MRX - Mahshahr Airport',
            ],
            [
                'iata_code' => 'AWZ',
                'name' => 'Lieutenant General Qasem Soleimani International Airport',
                'iata_code_name' => 'AWZ - Lieutenant General Qasem Soleimani International Airport',
            ],
            [
                'iata_code' => 'AEU',
                'name' => 'Abu Musa Island Airport',
                'iata_code_name' => 'AEU - Abu Musa Island Airport',
            ],
            [
                'iata_code' => 'BUZ',
                'name' => 'Bushehr Airport',
                'iata_code_name' => 'BUZ - Bushehr Airport',
            ],
            [
                'iata_code' => 'KNR',
                'name' => 'Jam Airport',
                'iata_code_name' => 'KNR - Jam Airport',
            ],
            [
                'iata_code' => 'KIH',
                'name' => 'Kish International Airport',
                'iata_code_name' => 'KIH - Kish International Airport',
            ],
            [
                'iata_code' => 'BDH',
                'name' => 'Bandar Lengeh International Airport',
                'iata_code_name' => 'BDH - Bandar Lengeh International Airport',
            ],
            [
                'iata_code' => 'PGU',
                'name' => 'Persian Gulf International Airport',
                'iata_code_name' => 'PGU - Persian Gulf International Airport',
            ],
            [
                'iata_code' => 'KHK',
                'name' => 'Khark Airport',
                'iata_code_name' => 'KHK - Khark Airport',
            ],
            [
                'iata_code' => 'SXI',
                'name' => 'Siri Airport',
                'iata_code_name' => 'SXI - Siri Airport',
            ],
            [
                'iata_code' => 'LVP',
                'name' => 'Lavan Airport',
                'iata_code_name' => 'LVP - Lavan Airport',
            ],
            [
                'iata_code' => 'KSH',
                'name' => 'Shahid Ashrafi Esfahani Airport',
                'iata_code_name' => 'KSH - Shahid Ashrafi Esfahani Airport',
            ],
            [
                'iata_code' => 'IIL',
                'name' => 'Ilam Airport',
                'iata_code_name' => 'IIL - Ilam Airport',
            ],
            [
                'iata_code' => 'KHD',
                'name' => 'Khoram Abad Airport',
                'iata_code_name' => 'KHD - Khoram Abad Airport',
            ],
            [
                'iata_code' => 'SDG',
                'name' => 'Sanandaj Airport',
                'iata_code_name' => 'SDG - Sanandaj Airport',
            ],
            [
                'iata_code' => 'KKS',
                'name' => 'Kashan Airport',
                'iata_code_name' => 'KKS - Kashan Airport',
            ],
            [
                'iata_code' => 'IFN',
                'name' => 'Isfahan Shahid Beheshti International Airport',
                'iata_code_name' => 'IFN - Isfahan Shahid Beheshti International Airport',
            ],
            [
                'iata_code' => 'CQD',
                'name' => 'Shahrekord Airport',
                'iata_code_name' => 'CQD - Shahrekord Airport',
            ],
            [
                'iata_code' => 'RAS',
                'name' => 'Sardar-e-Jangal Airport',
                'iata_code_name' => 'RAS - Sardar-e-Jangal Airport',
            ],
            [
                'iata_code' => 'HDM',
                'name' => 'Hamadan Airport',
                'iata_code_name' => 'HDM - Hamadan Airport',
            ],
            [
                'iata_code' => 'NUJ',
                'name' => 'Nojeh Air Base',
                'iata_code_name' => 'NUJ - Nojeh Air Base',
            ],
            [
                'iata_code' => 'IKA',
                'name' => 'Imam Khomeini International Airport',
                'iata_code_name' => 'IKA - Imam Khomeini International Airport',
            ],
            [
                'iata_code' => 'THR',
                'name' => 'Mehrabad International Airport',
                'iata_code_name' => 'THR - Mehrabad International Airport',
            ],
            [
                'iata_code' => 'GZW',
                'name' => 'Qazvin Airport',
                'iata_code_name' => 'GZW - Qazvin Airport',
            ],
            [
                'iata_code' => 'PYK',
                'name' => 'Payam Karaj International Airport',
                'iata_code_name' => 'PYK - Payam Karaj International Airport',
            ],
            [
                'iata_code' => 'BND',
                'name' => 'Bandar Abbas International Airport',
                'iata_code_name' => 'BND - Bandar Abbas International Airport',
            ],
            [
                'iata_code' => 'JYR',
                'name' => 'Jiroft Airport',
                'iata_code_name' => 'JYR - Jiroft Airport',
            ],
            [
                'iata_code' => 'KER',
                'name' => 'Ayatollah Hashemi Rafsanjani International Airport',
                'iata_code_name' => 'KER - Ayatollah Hashemi Rafsanjani International Airport',
            ],
            [
                'iata_code' => 'BXR',
                'name' => 'Bam Airport',
                'iata_code_name' => 'BXR - Bam Airport',
            ],
            [
                'iata_code' => 'RJN',
                'name' => 'Rafsanjan Airport',
                'iata_code_name' => 'RJN - Rafsanjan Airport',
            ],
            [
                'iata_code' => 'SYJ',
                'name' => 'Sirjan Airport',
                'iata_code_name' => 'SYJ - Sirjan Airport',
            ],
            [
                'iata_code' => 'XBJ',
                'name' => 'Birjand International Airport',
                'iata_code_name' => 'XBJ - Birjand International Airport',
            ],
            [
                'iata_code' => 'CKT',
                'name' => 'Sarakhs Airport',
                'iata_code_name' => 'CKT - Sarakhs Airport',
            ],
            [
                'iata_code' => 'MHD',
                'name' => 'Mashhad International Airport',
                'iata_code_name' => 'MHD - Mashhad International Airport',
            ],
            [
                'iata_code' => 'BJB',
                'name' => 'Bojnord Airport',
                'iata_code_name' => 'BJB - Bojnord Airport',
            ],
            [
                'iata_code' => 'AFZ',
                'name' => 'Sabzevar National Airport',
                'iata_code_name' => 'AFZ - Sabzevar National Airport',
            ],
            [
                'iata_code' => 'TCX',
                'name' => 'Tabas Airport',
                'iata_code_name' => 'TCX - Tabas Airport',
            ],
            [
                'iata_code' => 'GBT',
                'name' => 'Gorgan Airport',
                'iata_code_name' => 'GBT - Gorgan Airport',
            ],
            [
                'iata_code' => 'NSH',
                'name' => 'Nowshahr Airport',
                'iata_code_name' => 'NSH - Nowshahr Airport',
            ],
            [
                'iata_code' => 'RZR',
                'name' => 'Ramsar Airport',
                'iata_code_name' => 'RZR - Ramsar Airport',
            ],
            [
                'iata_code' => 'SRY',
                'name' => 'Sari Dasht-e Naz International Airport',
                'iata_code_name' => 'SRY - Sari Dasht-e Naz International Airport',
            ],
            [
                'iata_code' => 'FAZ',
                'name' => 'Fasa Airport',
                'iata_code_name' => 'FAZ - Fasa Airport',
            ],
            [
                'iata_code' => 'LRR',
                'name' => 'Lar Airport',
                'iata_code_name' => 'LRR - Lar Airport',
            ],
            [
                'iata_code' => 'LFM',
                'name' => 'Lamerd Airport',
                'iata_code_name' => 'LFM - Lamerd Airport',
            ],
            [
                'iata_code' => 'SYZ',
                'name' => 'Shiraz Shahid Dastghaib International Airport',
                'iata_code_name' => 'SYZ - Shiraz Shahid Dastghaib International Airport',
            ],
            [
                'iata_code' => 'YES',
                'name' => 'Yasuj Airport',
                'iata_code_name' => 'YES - Yasuj Airport',
            ],
            [
                'iata_code' => 'ADU',
                'name' => 'Ardabil Airport',
                'iata_code_name' => 'ADU - Ardabil Airport',
            ],
            [
                'iata_code' => 'OMH',
                'name' => 'Urmia Airport',
                'iata_code_name' => 'OMH - Urmia Airport',
            ],
            [
                'iata_code' => 'TBZ',
                'name' => 'Tabriz International Airport',
                'iata_code_name' => 'TBZ - Tabriz International Airport',
            ],
            [
                'iata_code' => 'IMQ',
                'name' => 'Maku National Airport',
                'iata_code_name' => 'IMQ - Maku National Airport',
            ],
            [
                'iata_code' => 'JWN',
                'name' => 'Zanjan Airport',
                'iata_code_name' => 'JWN - Zanjan Airport',
            ],
            [
                'iata_code' => 'AZD',
                'name' => 'Shahid Sadooghi Airport',
                'iata_code_name' => 'AZD - Shahid Sadooghi Airport',
            ],
            [
                'iata_code' => 'ACZ',
                'name' => 'Zabol Airport',
                'iata_code_name' => 'ACZ - Zabol Airport',
            ],
            [
                'iata_code' => 'ZBR',
                'name' => 'Chabahar Konarak International Airport',
                'iata_code_name' => 'ZBR - Chabahar Konarak International Airport',
            ],
            [
                'iata_code' => 'ZAH',
                'name' => 'Zahedan International Airport',
                'iata_code_name' => 'ZAH - Zahedan International Airport',
            ],
            [
                'iata_code' => 'IHR',
                'name' => 'Iranshahr Airport',
                'iata_code_name' => 'IHR - Iranshahr Airport',
            ],
            [
                'iata_code' => 'AMM',
                'name' => 'Queen Alia International Airport',
                'iata_code_name' => 'AMM - Queen Alia International Airport',
            ],
            [
                'iata_code' => 'ADJ',
                'name' => 'Amman Civil (Marka International) Airport',
                'iata_code_name' => 'ADJ - Amman Civil (Marka International) Airport',
            ],
            [
                'iata_code' => 'AQJ',
                'name' => 'Aqaba King Hussein International Airport',
                'iata_code_name' => 'AQJ - Aqaba King Hussein International Airport',
            ],
            [
                'iata_code' => 'XIJ',
                'name' => 'Ahmed Al Jaber Air Base',
                'iata_code_name' => 'XIJ - Ahmed Al Jaber Air Base',
            ],
            [
                'iata_code' => 'KWI',
                'name' => 'Kuwait International Airport',
                'iata_code_name' => 'KWI - Kuwait International Airport',
            ],
            [
                'iata_code' => 'BEY',
                'name' => 'Beirut Rafic Hariri International Airport',
                'iata_code_name' => 'BEY - Beirut Rafic Hariri International Airport',
            ],
            [
                'iata_code' => 'KYE',
                'name' => 'Rene Mouawad Air Base / Kleyate Airport',
                'iata_code_name' => 'KYE - Rene Mouawad Air Base / Kleyate Airport',
            ],
            [
                'iata_code' => 'DQM',
                'name' => 'Duqm International Airport',
                'iata_code_name' => 'DQM - Duqm International Airport',
            ],
            [
                'iata_code' => 'MNH',
                'name' => 'Mussanah Airport',
                'iata_code_name' => 'MNH - Mussanah Airport',
            ],
            [
                'iata_code' => 'AUH',
                'name' => 'Zayed International Airport',
                'iata_code_name' => 'AUH - Zayed International Airport',
            ],
            [
                'iata_code' => 'AZI',
                'name' => 'Al Bateen Executive Airport',
                'iata_code_name' => 'AZI - Al Bateen Executive Airport',
            ],
            [
                'iata_code' => 'AAN',
                'name' => 'Al Ain International Airport',
                'iata_code_name' => 'AAN - Al Ain International Airport',
            ],
            [
                'iata_code' => 'DHF',
                'name' => 'Al Dhafra Air Base',
                'iata_code_name' => 'DHF - Al Dhafra Air Base',
            ],
            [
                'iata_code' => 'XSB',
                'name' => 'Sir Bani Yas Airport',
                'iata_code_name' => 'XSB - Sir Bani Yas Airport',
            ],
            [
                'iata_code' => 'DXB',
                'name' => 'Dubai International Airport',
                'iata_code_name' => 'DXB - Dubai International Airport',
            ],
            [
                'iata_code' => 'NHD',
                'name' => 'Al Minhad Air Base',
                'iata_code_name' => 'NHD - Al Minhad Air Base',
            ],
            [
                'iata_code' => 'DWC',
                'name' => 'Al Maktoum International Airport',
                'iata_code_name' => 'DWC - Al Maktoum International Airport',
            ],
            [
                'iata_code' => 'FJR',
                'name' => 'Fujairah International Airport',
                'iata_code_name' => 'FJR - Fujairah International Airport',
            ],
            [
                'iata_code' => 'RKT',
                'name' => 'Ras Al Khaimah International Airport',
                'iata_code_name' => 'RKT - Ras Al Khaimah International Airport',
            ],
            [
                'iata_code' => 'SHJ',
                'name' => 'Sharjah International Airport',
                'iata_code_name' => 'SHJ - Sharjah International Airport',
            ],
            [
                'iata_code' => 'KHS',
                'name' => 'Khasab Airport',
                'iata_code_name' => 'KHS - Khasab Airport',
            ],
            [
                'iata_code' => 'MSH',
                'name' => 'RAFO Masirah',
                'iata_code_name' => 'MSH - RAFO Masirah',
            ],
            [
                'iata_code' => 'MCT',
                'name' => 'Muscat International Airport',
                'iata_code_name' => 'MCT - Muscat International Airport',
            ],
            [
                'iata_code' => 'SLL',
                'name' => 'Salalah Airport',
                'iata_code_name' => 'SLL - Salalah Airport',
            ],
            [
                'iata_code' => 'TTH',
                'name' => 'Thumrait Air Base',
                'iata_code_name' => 'TTH - Thumrait Air Base',
            ],
            [
                'iata_code' => 'BHV',
                'name' => 'Bahawalpur Airport',
                'iata_code_name' => 'BHV - Bahawalpur Airport',
            ],
            [
                'iata_code' => 'CJL',
                'name' => 'Chitral Airport',
                'iata_code_name' => 'CJL - Chitral Airport',
            ],
            [
                'iata_code' => 'DEA',
                'name' => 'Dera Ghazi Khan Airport',
                'iata_code_name' => 'DEA - Dera Ghazi Khan Airport',
            ],
            [
                'iata_code' => 'DSK',
                'name' => 'Dera Ismael Khan Airport [IN-ACTIVE]',
                'iata_code_name' => 'DSK - Dera Ismael Khan Airport [IN-ACTIVE]',
            ],
            [
                'iata_code' => 'LYP',
                'name' => 'Faisalabad International Airport',
                'iata_code_name' => 'LYP - Faisalabad International Airport',
            ],
            [
                'iata_code' => 'GWD',
                'name' => 'New Gwadar International Airport',
                'iata_code_name' => 'GWD - New Gwadar International Airport',
            ],
            [
                'iata_code' => 'GIL',
                'name' => 'Gilgit Airport',
                'iata_code_name' => 'GIL - Gilgit Airport',
            ],
            [
                'iata_code' => 'ISB',
                'name' => 'Islamabad International Airport',
                'iata_code_name' => 'ISB - Islamabad International Airport',
            ],
            [
                'iata_code' => 'JAG',
                'name' => 'Shahbaz Air Base',
                'iata_code_name' => 'JAG - Shahbaz Air Base',
            ],
            [
                'iata_code' => 'KHI',
                'name' => 'Jinnah International Airport',
                'iata_code_name' => 'KHI - Jinnah International Airport',
            ],
            [
                'iata_code' => 'LHE',
                'name' => 'Allama Iqbal International Airport',
                'iata_code_name' => 'LHE - Allama Iqbal International Airport',
            ],
            [
                'iata_code' => 'XJM',
                'name' => 'Mangla Airport',
                'iata_code_name' => 'XJM - Mangla Airport',
            ],
            [
                'iata_code' => 'MFG',
                'name' => 'Muzaffarabad Airport',
                'iata_code_name' => 'MFG - Muzaffarabad Airport',
            ],
            [
                'iata_code' => 'MWD',
                'name' => 'Mianwali Air Base',
                'iata_code_name' => 'MWD - Mianwali Air Base',
            ],
            [
                'iata_code' => 'MJD',
                'name' => 'Moenjodaro Airport',
                'iata_code_name' => 'MJD - Moenjodaro Airport',
            ],
            [
                'iata_code' => 'ATG',
                'name' => 'Minhas Air Base',
                'iata_code_name' => 'ATG - Minhas Air Base',
            ],
            [
                'iata_code' => 'MUX',
                'name' => 'Multan International Airport',
                'iata_code_name' => 'MUX - Multan International Airport',
            ],
            [
                'iata_code' => 'WNS',
                'name' => 'Shaheed Benazirabad Airport',
                'iata_code_name' => 'WNS - Shaheed Benazirabad Airport',
            ],
            [
                'iata_code' => 'PJG',
                'name' => 'Panjgur Airport',
                'iata_code_name' => 'PJG - Panjgur Airport',
            ],
            [
                'iata_code' => 'PSI',
                'name' => 'Pasni Airport',
                'iata_code_name' => 'PSI - Pasni Airport',
            ],
            [
                'iata_code' => 'PEW',
                'name' => 'Peshawar International Airport',
                'iata_code_name' => 'PEW - Peshawar International Airport',
            ],
            [
                'iata_code' => 'UET',
                'name' => 'Quetta International Airport',
                'iata_code_name' => 'UET - Quetta International Airport',
            ],
            [
                'iata_code' => 'RYK',
                'name' => 'Shaikh Zaid Airport',
                'iata_code_name' => 'RYK - Shaikh Zaid Airport',
            ],
            [
                'iata_code' => 'RAZ',
                'name' => 'Rawalakot Airport',
                'iata_code_name' => 'RAZ - Rawalakot Airport',
            ],
            [
                'iata_code' => 'KDU',
                'name' => 'Skardu Airport',
                'iata_code_name' => 'KDU - Skardu Airport',
            ],
            [
                'iata_code' => 'SKZ',
                'name' => 'Sukkur Airport',
                'iata_code_name' => 'SKZ - Sukkur Airport',
            ],
            [
                'iata_code' => 'SYW',
                'name' => 'Sehwan Sharif Airport',
                'iata_code_name' => 'SYW - Sehwan Sharif Airport',
            ],
            [
                'iata_code' => 'SGI',
                'name' => 'Mushaf Air Base',
                'iata_code_name' => 'SGI - Mushaf Air Base',
            ],
            [
                'iata_code' => 'SDT',
                'name' => 'Saidu Sharif Airport',
                'iata_code_name' => 'SDT - Saidu Sharif Airport',
            ],
            [
                'iata_code' => 'SKT',
                'name' => 'Sialkot International Airport',
                'iata_code_name' => 'SKT - Sialkot International Airport',
            ],
            [
                'iata_code' => 'SUL',
                'name' => 'Sui Airport',
                'iata_code_name' => 'SUL - Sui Airport',
            ],
            [
                'iata_code' => 'TUK',
                'name' => 'Turbat International Airport',
                'iata_code_name' => 'TUK - Turbat International Airport',
            ],
            [
                'iata_code' => 'PZH',
                'name' => 'Zhob Airport',
                'iata_code_name' => 'PZH - Zhob Airport',
            ],
            [
                'iata_code' => 'IQA',
                'name' => 'Al Asad Air Base',
                'iata_code_name' => 'IQA - Al Asad Air Base',
            ],
            [
                'iata_code' => 'TQD',
                'name' => 'Al Taqaddum Air Base',
                'iata_code_name' => 'TQD - Al Taqaddum Air Base',
            ],
            [
                'iata_code' => 'BGW',
                'name' => 'Baghdad International Airport / New Al Muthana Air Base',
                'iata_code_name' => 'BGW - Baghdad International Airport / New Al Muthana Air Base',
            ],
            [
                'iata_code' => 'OSM',
                'name' => 'Mosul International Airport',
                'iata_code_name' => 'OSM - Mosul International Airport',
            ],
            [
                'iata_code' => 'EBL',
                'name' => 'Erbil International Airport',
                'iata_code_name' => 'EBL - Erbil International Airport',
            ],
            [
                'iata_code' => 'KIK',
                'name' => 'Kirkuk Air Base',
                'iata_code_name' => 'KIK - Kirkuk Air Base',
            ],
            [
                'iata_code' => 'BSR',
                'name' => 'Basra International Airport',
                'iata_code_name' => 'BSR - Basra International Airport',
            ],
            [
                'iata_code' => 'NJF',
                'name' => 'Al Najaf International Airport',
                'iata_code_name' => 'NJF - Al Najaf International Airport',
            ],
            [
                'iata_code' => 'RQW',
                'name' => 'Qayyarah West Airport',
                'iata_code_name' => 'RQW - Qayyarah West Airport',
            ],
            [
                'iata_code' => 'ISU',
                'name' => 'Sulaymaniyah International Airport',
                'iata_code_name' => 'ISU - Sulaymaniyah International Airport',
            ],
            [
                'iata_code' => 'XNH',
                'name' => 'Ali Air Base',
                'iata_code_name' => 'XNH - Ali Air Base',
            ],
            [
                'iata_code' => 'ALP',
                'name' => 'Aleppo International Airport',
                'iata_code_name' => 'ALP - Aleppo International Airport',
            ],
            [
                'iata_code' => 'DAM',
                'name' => 'Damascus International Airport',
                'iata_code_name' => 'DAM - Damascus International Airport',
            ],
            [
                'iata_code' => 'DEZ',
                'name' => 'Deir ez-Zor Airport',
                'iata_code_name' => 'DEZ - Deir ez-Zor Airport',
            ],
            [
                'iata_code' => 'KAC',
                'name' => 'Qamishli Airport',
                'iata_code_name' => 'KAC - Qamishli Airport',
            ],
            [
                'iata_code' => 'LTK',
                'name' => 'Hmeimim Air Base',
                'iata_code_name' => 'LTK - Hmeimim Air Base',
            ],
            [
                'iata_code' => 'PMS',
                'name' => 'Palmyra Airport',
                'iata_code_name' => 'PMS - Palmyra Airport',
            ],
            [
                'iata_code' => 'DIA',
                'name' => 'Doha International Airport',
                'iata_code_name' => 'DIA - Doha International Airport',
            ],
            [
                'iata_code' => 'XJD',
                'name' => 'Al Udeid Air Base',
                'iata_code_name' => 'XJD - Al Udeid Air Base',
            ],
            [
                'iata_code' => 'DOH',
                'name' => 'Hamad International Airport',
                'iata_code_name' => 'DOH - Hamad International Airport',
            ],
            [
                'iata_code' => 'ADE',
                'name' => 'Aden International Airport',
                'iata_code_name' => 'ADE - Aden International Airport',
            ],
            [
                'iata_code' => 'AXK',
                'name' => 'Ataq Airport',
                'iata_code_name' => 'AXK - Ataq Airport',
            ],
            [
                'iata_code' => 'AAY',
                'name' => 'Al Ghaydah International Airport',
                'iata_code_name' => 'AAY - Al Ghaydah International Airport',
            ],
            [
                'iata_code' => 'RIY',
                'name' => 'Riyan Mukalla International Airport',
                'iata_code_name' => 'RIY - Riyan Mukalla International Airport',
            ],
            [
                'iata_code' => 'SAH',
                'name' => 'Sanaa International Airport',
                'iata_code_name' => 'SAH - Sanaa International Airport',
            ],
            [
                'iata_code' => 'SCT',
                'name' => 'Socotra International Airport',
                'iata_code_name' => 'SCT - Socotra International Airport',
            ],
            [
                'iata_code' => 'GXF',
                'name' => 'Seiyun Hadhramaut International Airport',
                'iata_code_name' => 'GXF - Seiyun Hadhramaut International Airport',
            ],
            [
                'iata_code' => 'TAI',
                'name' => 'Ta\'izz International Airport',
                'iata_code_name' => 'TAI - Ta\'izz International Airport',
            ],
            [
                'iata_code' => 'PAQ',
                'name' => 'Warren "Bud" Woods Palmer Municipal Airport',
                'iata_code_name' => 'PAQ - Warren "Bud" Woods Palmer Municipal Airport',
            ],
            [
                'iata_code' => 'BTI',
                'name' => 'Barter Island Long Range Radar Station Airport',
                'iata_code_name' => 'BTI - Barter Island Long Range Radar Station Airport',
            ],
            [
                'iata_code' => 'BET',
                'name' => 'Bethel Airport',
                'iata_code_name' => 'BET - Bethel Airport',
            ],
            [
                'iata_code' => 'BIG',
                'name' => 'Allen Army Airfield',
                'iata_code_name' => 'BIG - Allen Army Airfield',
            ],
            [
                'iata_code' => 'BRW',
                'name' => 'Wiley Post Will Rogers Memorial Airport',
                'iata_code_name' => 'BRW - Wiley Post Will Rogers Memorial Airport',
            ],
            [
                'iata_code' => 'CDB',
                'name' => 'Cold Bay Airport',
                'iata_code_name' => 'CDB - Cold Bay Airport',
            ],
            [
                'iata_code' => 'CDV',
                'name' => 'Merle K (Mudhole) Smith Airport',
                'iata_code_name' => 'CDV - Merle K (Mudhole) Smith Airport',
            ],
            [
                'iata_code' => 'CZF',
                'name' => 'Cape Romanzof LRRS Airport',
                'iata_code_name' => 'CZF - Cape Romanzof LRRS Airport',
            ],
            [
                'iata_code' => 'DRG',
                'name' => 'Deering Airport',
                'iata_code_name' => 'DRG - Deering Airport',
            ],
            [
                'iata_code' => 'ADK',
                'name' => 'Adak Airport',
                'iata_code_name' => 'ADK - Adak Airport',
            ],
            [
                'iata_code' => 'DLG',
                'name' => 'Dillingham Airport',
                'iata_code_name' => 'DLG - Dillingham Airport',
            ],
            [
                'iata_code' => 'ADQ',
                'name' => 'Kodiak Airport',
                'iata_code_name' => 'ADQ - Kodiak Airport',
            ],
            [
                'iata_code' => 'DUT',
                'name' => 'Tom Madsen (Dutch Harbor) Airport',
                'iata_code_name' => 'DUT - Tom Madsen (Dutch Harbor) Airport',
            ],
            [
                'iata_code' => 'EDF',
                'name' => 'Elmendorf Air Force Base',
                'iata_code_name' => 'EDF - Elmendorf Air Force Base',
            ],
            [
                'iata_code' => 'EHM',
                'name' => 'Cape Newenham LRRS Airport',
                'iata_code_name' => 'EHM - Cape Newenham LRRS Airport',
            ],
            [
                'iata_code' => 'EIL',
                'name' => 'Eielson Air Force Base',
                'iata_code_name' => 'EIL - Eielson Air Force Base',
            ],
            [
                'iata_code' => 'EMK',
                'name' => 'Emmonak Airport',
                'iata_code_name' => 'EMK - Emmonak Airport',
            ],
            [
                'iata_code' => 'ENA',
                'name' => 'Kenai Municipal Airport',
                'iata_code_name' => 'ENA - Kenai Municipal Airport',
            ],
            [
                'iata_code' => 'FAI',
                'name' => 'Fairbanks International Airport',
                'iata_code_name' => 'FAI - Fairbanks International Airport',
            ],
            [
                'iata_code' => 'FBK',
                'name' => 'Ladd Army Airfield',
                'iata_code_name' => 'FBK - Ladd Army Airfield',
            ],
            [
                'iata_code' => 'ABL',
                'name' => 'Ambler Airport',
                'iata_code_name' => 'ABL - Ambler Airport',
            ],
            [
                'iata_code' => 'GAL',
                'name' => 'Edward G. Pitka Sr Airport',
                'iata_code_name' => 'GAL - Edward G. Pitka Sr Airport',
            ],
            [
                'iata_code' => 'GKN',
                'name' => 'Gulkana Airport',
                'iata_code_name' => 'GKN - Gulkana Airport',
            ],
            [
                'iata_code' => 'GAM',
                'name' => 'Gambell Airport',
                'iata_code_name' => 'GAM - Gambell Airport',
            ],
            [
                'iata_code' => 'GST',
                'name' => 'Gustavus Airport',
                'iata_code_name' => 'GST - Gustavus Airport',
            ],
            [
                'iata_code' => 'HCR',
                'name' => 'Holy Cross Airport',
                'iata_code_name' => 'HCR - Holy Cross Airport',
            ],
            [
                'iata_code' => 'HSL',
                'name' => 'Huslia Airport',
                'iata_code_name' => 'HSL - Huslia Airport',
            ],
            [
                'iata_code' => 'HNS',
                'name' => 'Haines Airport',
                'iata_code_name' => 'HNS - Haines Airport',
            ],
            [
                'iata_code' => 'HOM',
                'name' => 'Homer Airport',
                'iata_code_name' => 'HOM - Homer Airport',
            ],
            [
                'iata_code' => 'EGX',
                'name' => 'Egegik Airport',
                'iata_code_name' => 'EGX - Egegik Airport',
            ],
            [
                'iata_code' => 'IAN',
                'name' => 'Bob Baker Memorial Airport',
                'iata_code_name' => 'IAN - Bob Baker Memorial Airport',
            ],
            [
                'iata_code' => 'ILI',
                'name' => 'Iliamna Airport',
                'iata_code_name' => 'ILI - Iliamna Airport',
            ],
            [
                'iata_code' => 'UTO',
                'name' => 'Indian Mountain LRRS Airport',
                'iata_code_name' => 'UTO - Indian Mountain LRRS Airport',
            ],
            [
                'iata_code' => 'JNU',
                'name' => 'Juneau International Airport',
                'iata_code_name' => 'JNU - Juneau International Airport',
            ],
            [
                'iata_code' => 'AKN',
                'name' => 'King Salmon Airport',
                'iata_code_name' => 'AKN - King Salmon Airport',
            ],
            [
                'iata_code' => 'AKP',
                'name' => 'Anaktuvuk Pass Airport',
                'iata_code_name' => 'AKP - Anaktuvuk Pass Airport',
            ],
            [
                'iata_code' => 'KTN',
                'name' => 'Ketchikan International Airport',
                'iata_code_name' => 'KTN - Ketchikan International Airport',
            ],
            [
                'iata_code' => 'KLW',
                'name' => 'Klawock Airport',
                'iata_code_name' => 'KLW - Klawock Airport',
            ],
            [
                'iata_code' => 'LUR',
                'name' => 'Cape Lisburne LRRS Airport',
                'iata_code_name' => 'LUR - Cape Lisburne LRRS Airport',
            ],
            [
                'iata_code' => 'MCG',
                'name' => 'McGrath Airport',
                'iata_code_name' => 'MCG - McGrath Airport',
            ],
            [
                'iata_code' => 'MRI',
                'name' => 'Merrill Field',
                'iata_code_name' => 'MRI - Merrill Field',
            ],
            [
                'iata_code' => 'MYU',
                'name' => 'Mekoryuk Airport',
                'iata_code_name' => 'MYU - Mekoryuk Airport',
            ],
            [
                'iata_code' => 'ANC',
                'name' => 'Ted Stevens Anchorage International Airport',
                'iata_code_name' => 'ANC - Ted Stevens Anchorage International Airport',
            ],
            [
                'iata_code' => 'ANI',
                'name' => 'Aniak Airport',
                'iata_code_name' => 'ANI - Aniak Airport',
            ],
            [
                'iata_code' => 'ENN',
                'name' => 'Nenana Municipal Airport',
                'iata_code_name' => 'ENN - Nenana Municipal Airport',
            ],
            [
                'iata_code' => 'ANN',
                'name' => 'Annette Island Airport',
                'iata_code_name' => 'ANN - Annette Island Airport',
            ],
            [
                'iata_code' => 'ANV',
                'name' => 'Anvik Airport',
                'iata_code_name' => 'ANV - Anvik Airport',
            ],
            [
                'iata_code' => 'OME',
                'name' => 'Nome Airport',
                'iata_code_name' => 'OME - Nome Airport',
            ],
            [
                'iata_code' => 'ORT',
                'name' => 'Northway Airport',
                'iata_code_name' => 'ORT - Northway Airport',
            ],
            [
                'iata_code' => 'OTZ',
                'name' => 'Ralph Wien Memorial Airport',
                'iata_code_name' => 'OTZ - Ralph Wien Memorial Airport',
            ],
            [
                'iata_code' => 'STG',
                'name' => 'St George Airport',
                'iata_code_name' => 'STG - St George Airport',
            ],
            [
                'iata_code' => 'KPC',
                'name' => 'Port Clarence Coast Guard Station',
                'iata_code_name' => 'KPC - Port Clarence Coast Guard Station',
            ],
            [
                'iata_code' => 'PSG',
                'name' => 'Petersburg James A Johnson Airport',
                'iata_code_name' => 'PSG - Petersburg James A Johnson Airport',
            ],
            [
                'iata_code' => 'PTH',
                'name' => 'Port Heiden Airport',
                'iata_code_name' => 'PTH - Port Heiden Airport',
            ],
            [
                'iata_code' => 'PTU',
                'name' => 'Platinum Airport',
                'iata_code_name' => 'PTU - Platinum Airport',
            ],
            [
                'iata_code' => 'NUI',
                'name' => 'Nuiqsut Airport',
                'iata_code_name' => 'NUI - Nuiqsut Airport',
            ],
            [
                'iata_code' => 'ARC',
                'name' => 'Arctic Village Airport',
                'iata_code_name' => 'ARC - Arctic Village Airport',
            ],
            [
                'iata_code' => 'RBY',
                'name' => 'Ruby Airport',
                'iata_code_name' => 'RBY - Ruby Airport',
            ],
            [
                'iata_code' => 'SVA',
                'name' => 'Savoonga Airport',
                'iata_code_name' => 'SVA - Savoonga Airport',
            ],
            [
                'iata_code' => 'SCC',
                'name' => 'Deadhorse Airport',
                'iata_code_name' => 'SCC - Deadhorse Airport',
            ],
            [
                'iata_code' => 'SDP',
                'name' => 'Sand Point Airport',
                'iata_code_name' => 'SDP - Sand Point Airport',
            ],
            [
                'iata_code' => 'SIT',
                'name' => 'Sitka Rocky Gutierrez Airport',
                'iata_code_name' => 'SIT - Sitka Rocky Gutierrez Airport',
            ],
            [
                'iata_code' => 'SNP',
                'name' => 'St Paul Island Airport',
                'iata_code_name' => 'SNP - St Paul Island Airport',
            ],
            [
                'iata_code' => 'SVW',
                'name' => 'Sparrevohn LRRS Airport',
                'iata_code_name' => 'SVW - Sparrevohn LRRS Airport',
            ],
            [
                'iata_code' => 'SXQ',
                'name' => 'Soldotna Airport',
                'iata_code_name' => 'SXQ - Soldotna Airport',
            ],
            [
                'iata_code' => 'SYA',
                'name' => 'Eareckson Air Station',
                'iata_code_name' => 'SYA - Eareckson Air Station',
            ],
            [
                'iata_code' => 'TKA',
                'name' => 'Talkeetna Airport',
                'iata_code_name' => 'TKA - Talkeetna Airport',
            ],
            [
                'iata_code' => 'TLJ',
                'name' => 'Tatalina LRRS Airport',
                'iata_code_name' => 'TLJ - Tatalina LRRS Airport',
            ],
            [
                'iata_code' => 'ATK',
                'name' => 'Atqasuk Edward Burnell Sr Memorial Airport',
                'iata_code_name' => 'ATK - Atqasuk Edward Burnell Sr Memorial Airport',
            ],
            [
                'iata_code' => 'UNK',
                'name' => 'Unalakleet Airport',
                'iata_code_name' => 'UNK - Unalakleet Airport',
            ],
            [
                'iata_code' => 'VDZ',
                'name' => 'Valdez Pioneer Field',
                'iata_code_name' => 'VDZ - Valdez Pioneer Field',
            ],
            [
                'iata_code' => 'SWD',
                'name' => 'Seward Airport',
                'iata_code_name' => 'SWD - Seward Airport',
            ],
            [
                'iata_code' => 'WRG',
                'name' => 'Wrangell Airport',
                'iata_code_name' => 'WRG - Wrangell Airport',
            ],
            [
                'iata_code' => 'AIN',
                'name' => 'Wainwright Airport',
                'iata_code_name' => 'AIN - Wainwright Airport',
            ],
            [
                'iata_code' => 'WWA',
                'name' => 'Wasilla Airport',
                'iata_code_name' => 'WWA - Wasilla Airport',
            ],
            [
                'iata_code' => 'YAK',
                'name' => 'Yakutat Airport',
                'iata_code_name' => 'YAK - Yakutat Airport',
            ],
            [
                'iata_code' => 'CIS',
                'name' => 'Canton Island Airport',
                'iata_code_name' => 'CIS - Canton Island Airport',
            ],
            [
                'iata_code' => 'FYU',
                'name' => 'Fort Yukon Airport',
                'iata_code_name' => 'FYU - Fort Yukon Airport',
            ],
            [
                'iata_code' => 'ROP',
                'name' => 'Rota International Airport',
                'iata_code_name' => 'ROP - Rota International Airport',
            ],
            [
                'iata_code' => 'SPN',
                'name' => 'Saipan International Airport',
                'iata_code_name' => 'SPN - Saipan International Airport',
            ],
            [
                'iata_code' => 'UAM',
                'name' => 'Andersen Air Force Base',
                'iata_code_name' => 'UAM - Andersen Air Force Base',
            ],
            [
                'iata_code' => 'GUM',
                'name' => 'Antonio B. Won Pat International Airport',
                'iata_code_name' => 'GUM - Antonio B. Won Pat International Airport',
            ],
            [
                'iata_code' => 'TIQ',
                'name' => 'Tinian International Airport',
                'iata_code_name' => 'TIQ - Tinian International Airport',
            ],
            [
                'iata_code' => 'BKH',
                'name' => 'Barking Sands Airport',
                'iata_code_name' => 'BKH - Barking Sands Airport',
            ],
            [
                'iata_code' => 'HNM',
                'name' => 'Hana Airport',
                'iata_code_name' => 'HNM - Hana Airport',
            ],
            [
                'iata_code' => 'HIK',
                'name' => 'Hickam Air Force Base',
                'iata_code_name' => 'HIK - Hickam Air Force Base',
            ],
            [
                'iata_code' => 'JHM',
                'name' => 'Kapalua Airport',
                'iata_code_name' => 'JHM - Kapalua Airport',
            ],
            [
                'iata_code' => 'JRF',
                'name' => 'Kalaeloa Airport',
                'iata_code_name' => 'JRF - Kalaeloa Airport',
            ],
            [
                'iata_code' => 'KOA',
                'name' => 'Ellison Onizuka Kona International Airport at Keahole',
                'iata_code_name' => 'KOA - Ellison Onizuka Kona International Airport at Keahole',
            ],
            [
                'iata_code' => 'LIH',
                'name' => 'Lihue Airport',
                'iata_code_name' => 'LIH - Lihue Airport',
            ],
            [
                'iata_code' => 'MKK',
                'name' => 'Molokai Airport',
                'iata_code_name' => 'MKK - Molokai Airport',
            ],
            [
                'iata_code' => 'MUE',
                'name' => 'Waimea Kohala Airport',
                'iata_code_name' => 'MUE - Waimea Kohala Airport',
            ],
            [
                'iata_code' => 'NGF',
                'name' => 'Kaneohe Bay MCAS (Marion E. Carl Field) Airport',
                'iata_code_name' => 'NGF - Kaneohe Bay MCAS (Marion E. Carl Field) Airport',
            ],
            [
                'iata_code' => 'HNL',
                'name' => 'Daniel K Inouye International Airport',
                'iata_code_name' => 'HNL - Daniel K Inouye International Airport',
            ],
            [
                'iata_code' => 'LNY',
                'name' => 'Lanai Airport',
                'iata_code_name' => 'LNY - Lanai Airport',
            ],
            [
                'iata_code' => 'OGG',
                'name' => 'Kahului International Airport',
                'iata_code_name' => 'OGG - Kahului International Airport',
            ],
            [
                'iata_code' => 'ITO',
                'name' => 'Hilo International Airport',
                'iata_code_name' => 'ITO - Hilo International Airport',
            ],
            [
                'iata_code' => 'MAJ',
                'name' => 'Marshall Islands International Airport',
                'iata_code_name' => 'MAJ - Marshall Islands International Airport',
            ],
            [
                'iata_code' => 'KWA',
                'name' => 'Bucholz Army Air Field',
                'iata_code_name' => 'KWA - Bucholz Army Air Field',
            ],
            [
                'iata_code' => 'CXI',
                'name' => 'Cassidy International Airport',
                'iata_code_name' => 'CXI - Cassidy International Airport',
            ],
            [
                'iata_code' => 'MDY',
                'name' => 'Henderson Field',
                'iata_code_name' => 'MDY - Henderson Field',
            ],
            [
                'iata_code' => 'PIZ',
                'name' => 'Point Lay LRRS Airport',
                'iata_code_name' => 'PIZ - Point Lay LRRS Airport',
            ],
            [
                'iata_code' => 'TKK',
                'name' => 'Chuuk International Airport',
                'iata_code_name' => 'TKK - Chuuk International Airport',
            ],
            [
                'iata_code' => 'PNI',
                'name' => 'Pohnpei International Airport',
                'iata_code_name' => 'PNI - Pohnpei International Airport',
            ],
            [
                'iata_code' => 'ROR',
                'name' => 'Babelthuap Airport',
                'iata_code_name' => 'ROR - Babelthuap Airport',
            ],
            [
                'iata_code' => 'KSA',
                'name' => 'Kosrae International Airport',
                'iata_code_name' => 'KSA - Kosrae International Airport',
            ],
            [
                'iata_code' => 'YAP',
                'name' => 'Yap International Airport',
                'iata_code_name' => 'YAP - Yap International Airport',
            ],
            [
                'iata_code' => 'AWK',
                'name' => 'Wake Island Airfield',
                'iata_code_name' => 'AWK - Wake Island Airfield',
            ],
            [
                'iata_code' => 'KNH',
                'name' => 'Kinmen Airport',
                'iata_code_name' => 'KNH - Kinmen Airport',
            ],
            [
                'iata_code' => 'LZN',
                'name' => 'Matsu Nangan Airport',
                'iata_code_name' => 'LZN - Matsu Nangan Airport',
            ],
            [
                'iata_code' => 'TTT',
                'name' => 'Taitung Airport',
                'iata_code_name' => 'TTT - Taitung Airport',
            ],
            [
                'iata_code' => 'KHH',
                'name' => 'Kaohsiung International Airport',
                'iata_code_name' => 'KHH - Kaohsiung International Airport',
            ],
            [
                'iata_code' => 'CYI',
                'name' => 'Chiayi Airport',
                'iata_code_name' => 'CYI - Chiayi Airport',
            ],
            [
                'iata_code' => 'HCN',
                'name' => 'Hengchun Airport',
                'iata_code_name' => 'HCN - Hengchun Airport',
            ],
            [
                'iata_code' => 'KYD',
                'name' => 'Lanyu Airport',
                'iata_code_name' => 'KYD - Lanyu Airport',
            ],
            [
                'iata_code' => 'RMQ',
                'name' => 'Taichung International Airport / Ching Chuang Kang Air Base',
                'iata_code_name' => 'RMQ - Taichung International Airport / Ching Chuang Kang Air Base',
            ],
            [
                'iata_code' => 'TNN',
                'name' => 'Tainan International Airport / Tainan Air Base',
                'iata_code_name' => 'TNN - Tainan International Airport / Tainan Air Base',
            ],
            [
                'iata_code' => 'HSZ',
                'name' => 'Hsinchu Air Base',
                'iata_code_name' => 'HSZ - Hsinchu Air Base',
            ],
            [
                'iata_code' => 'MZG',
                'name' => 'Penghu Magong Airport',
                'iata_code_name' => 'MZG - Penghu Magong Airport',
            ],
            [
                'iata_code' => 'PIF',
                'name' => 'Pingtung Air Force Base North',
                'iata_code_name' => 'PIF - Pingtung Air Force Base North',
            ],
            [
                'iata_code' => 'TSA',
                'name' => 'Taipei Songshan Airport',
                'iata_code_name' => 'TSA - Taipei Songshan Airport',
            ],
            [
                'iata_code' => 'TPE',
                'name' => 'Taiwan Taoyuan International Airport',
                'iata_code_name' => 'TPE - Taiwan Taoyuan International Airport',
            ],
            [
                'iata_code' => 'HUN',
                'name' => 'Hualien Airport',
                'iata_code_name' => 'HUN - Hualien Airport',
            ],
            [
                'iata_code' => 'NRT',
                'name' => 'Narita International Airport',
                'iata_code_name' => 'NRT - Narita International Airport',
            ],
            [
                'iata_code' => 'MMJ',
                'name' => 'Shinshu-Matsumoto Airport',
                'iata_code_name' => 'MMJ - Shinshu-Matsumoto Airport',
            ],
            [
                'iata_code' => 'IBR',
                'name' => 'Ibaraki Airport / JASDF Hyakuri Air Base',
                'iata_code_name' => 'IBR - Ibaraki Airport / JASDF Hyakuri Air Base',
            ],
            [
                'iata_code' => 'IWO',
                'name' => 'Ioto (Iwo Jima) Airbase',
                'iata_code_name' => 'IWO - Ioto (Iwo Jima) Airbase',
            ],
            [
                'iata_code' => 'KIX',
                'name' => 'Kansai International Airport',
                'iata_code_name' => 'KIX - Kansai International Airport',
            ],
            [
                'iata_code' => 'SHM',
                'name' => 'Nanki Shirahama Airport',
                'iata_code_name' => 'SHM - Nanki Shirahama Airport',
            ],
            [
                'iata_code' => 'UKB',
                'name' => 'Kobe Airport',
                'iata_code_name' => 'UKB - Kobe Airport',
            ],
            [
                'iata_code' => 'TJH',
                'name' => 'Konotori Tajima Airport',
                'iata_code_name' => 'TJH - Konotori Tajima Airport',
            ],
            [
                'iata_code' => 'OBO',
                'name' => 'Tokachi-Obihiro Airport',
                'iata_code_name' => 'OBO - Tokachi-Obihiro Airport',
            ],
            [
                'iata_code' => 'CTS',
                'name' => 'New Chitose Airport',
                'iata_code_name' => 'CTS - New Chitose Airport',
            ],
            [
                'iata_code' => 'HKD',
                'name' => 'Hakodate Airport',
                'iata_code_name' => 'HKD - Hakodate Airport',
            ],
            [
                'iata_code' => 'KUH',
                'name' => 'Kushiro Airport',
                'iata_code_name' => 'KUH - Kushiro Airport',
            ],
            [
                'iata_code' => 'MMB',
                'name' => 'Memanbetsu Airport',
                'iata_code_name' => 'MMB - Memanbetsu Airport',
            ],
            [
                'iata_code' => 'SHB',
                'name' => 'Nakashibetsu Airport',
                'iata_code_name' => 'SHB - Nakashibetsu Airport',
            ],
            [
                'iata_code' => 'OKD',
                'name' => 'Sapporo Okadama Airport',
                'iata_code_name' => 'OKD - Sapporo Okadama Airport',
            ],
            [
                'iata_code' => 'WKJ',
                'name' => 'Wakkanai Airport',
                'iata_code_name' => 'WKJ - Wakkanai Airport',
            ],
            [
                'iata_code' => 'IKI',
                'name' => 'Iki Airport',
                'iata_code_name' => 'IKI - Iki Airport',
            ],
            [
                'iata_code' => 'UBJ',
                'name' => 'Yamaguchi Ube Airport',
                'iata_code_name' => 'UBJ - Yamaguchi Ube Airport',
            ],
            [
                'iata_code' => 'TSJ',
                'name' => 'Tsushima Airport',
                'iata_code_name' => 'TSJ - Tsushima Airport',
            ],
            [
                'iata_code' => 'MBE',
                'name' => 'Monbetsu Airport',
                'iata_code_name' => 'MBE - Monbetsu Airport',
            ],
            [
                'iata_code' => 'AKJ',
                'name' => 'Asahikawa Airport',
                'iata_code_name' => 'AKJ - Asahikawa Airport',
            ],
            [
                'iata_code' => 'OIR',
                'name' => 'Okushiri Airport',
                'iata_code_name' => 'OIR - Okushiri Airport',
            ],
            [
                'iata_code' => 'RIS',
                'name' => 'Rishiri Airport',
                'iata_code_name' => 'RIS - Rishiri Airport',
            ],
            [
                'iata_code' => 'KUM',
                'name' => 'Yakushima Airport',
                'iata_code_name' => 'KUM - Yakushima Airport',
            ],
            [
                'iata_code' => 'FUJ',
                'name' => 'Fukue Airport',
                'iata_code_name' => 'FUJ - Fukue Airport',
            ],
            [
                'iata_code' => 'FUK',
                'name' => 'Fukuoka Airport',
                'iata_code_name' => 'FUK - Fukuoka Airport',
            ],
            [
                'iata_code' => 'TNE',
                'name' => 'New Tanegashima Airport',
                'iata_code_name' => 'TNE - New Tanegashima Airport',
            ],
            [
                'iata_code' => 'KOJ',
                'name' => 'Kagoshima Airport',
                'iata_code_name' => 'KOJ - Kagoshima Airport',
            ],
            [
                'iata_code' => 'KMI',
                'name' => 'Miyazaki Airport',
                'iata_code_name' => 'KMI - Miyazaki Airport',
            ],
            [
                'iata_code' => 'OIT',
                'name' => 'Oita Airport',
                'iata_code_name' => 'OIT - Oita Airport',
            ],
            [
                'iata_code' => 'KKJ',
                'name' => 'Kitakyushu Airport',
                'iata_code_name' => 'KKJ - Kitakyushu Airport',
            ],
            [
                'iata_code' => 'HSG',
                'name' => 'Saga Airport',
                'iata_code_name' => 'HSG - Saga Airport',
            ],
            [
                'iata_code' => 'KMJ',
                'name' => 'Kumamoto Airport',
                'iata_code_name' => 'KMJ - Kumamoto Airport',
            ],
            [
                'iata_code' => 'NGS',
                'name' => 'Nagasaki Airport',
                'iata_code_name' => 'NGS - Nagasaki Airport',
            ],
            [
                'iata_code' => 'NGO',
                'name' => 'Chubu Centrair International Airport',
                'iata_code_name' => 'NGO - Chubu Centrair International Airport',
            ],
            [
                'iata_code' => 'ASJ',
                'name' => 'Amami Airport',
                'iata_code_name' => 'ASJ - Amami Airport',
            ],
            [
                'iata_code' => 'OKE',
                'name' => 'Okinoerabu Airport',
                'iata_code_name' => 'OKE - Okinoerabu Airport',
            ],
            [
                'iata_code' => 'KKX',
                'name' => 'Kikai Airport',
                'iata_code_name' => 'KKX - Kikai Airport',
            ],
            [
                'iata_code' => 'TKN',
                'name' => 'Tokunoshima Airport',
                'iata_code_name' => 'TKN - Tokunoshima Airport',
            ],
            [
                'iata_code' => 'NKM',
                'name' => 'Nagoya Airport / JASDF Komaki Air Base',
                'iata_code_name' => 'NKM - Nagoya Airport / JASDF Komaki Air Base',
            ],
            [
                'iata_code' => 'FKJ',
                'name' => 'Fukui Airport',
                'iata_code_name' => 'FKJ - Fukui Airport',
            ],
            [
                'iata_code' => 'QGU',
                'name' => 'Gifu Airport',
                'iata_code_name' => 'QGU - Gifu Airport',
            ],
            [
                'iata_code' => 'KMQ',
                'name' => 'Komatsu Airport / JASDF Komatsu Air Base',
                'iata_code_name' => 'KMQ - Komatsu Airport / JASDF Komatsu Air Base',
            ],
            [
                'iata_code' => 'OKI',
                'name' => 'Oki Global Geopark Airport',
                'iata_code_name' => 'OKI - Oki Global Geopark Airport',
            ],
            [
                'iata_code' => 'FSZ',
                'name' => 'Mount Fuji Shizuoka Airport',
                'iata_code_name' => 'FSZ - Mount Fuji Shizuoka Airport',
            ],
            [
                'iata_code' => 'TOY',
                'name' => 'Toyama Airport',
                'iata_code_name' => 'TOY - Toyama Airport',
            ],
            [
                'iata_code' => 'NTQ',
                'name' => 'Noto Satoyama Airport',
                'iata_code_name' => 'NTQ - Noto Satoyama Airport',
            ],
            [
                'iata_code' => 'HIJ',
                'name' => 'Hiroshima Airport',
                'iata_code_name' => 'HIJ - Hiroshima Airport',
            ],
            [
                'iata_code' => 'OKJ',
                'name' => 'Okayama Momotaro Airport',
                'iata_code_name' => 'OKJ - Okayama Momotaro Airport',
            ],
            [
                'iata_code' => 'IZO',
                'name' => 'Izumo Enmusubi Airport',
                'iata_code_name' => 'IZO - Izumo Enmusubi Airport',
            ],
            [
                'iata_code' => 'YGJ',
                'name' => 'Yonago Kitaro Airport / JASDF Miho Air Base',
                'iata_code_name' => 'YGJ - Yonago Kitaro Airport / JASDF Miho Air Base',
            ],
            [
                'iata_code' => 'IWK',
                'name' => 'Iwakuni Kintaikyo Airport / Marine Corps Air Station Iwakuni',
                'iata_code_name' => 'IWK - Iwakuni Kintaikyo Airport / Marine Corps Air Station Iwakuni',
            ],
            [
                'iata_code' => 'KCZ',
                'name' => 'Kochi Ryoma Airport',
                'iata_code_name' => 'KCZ - Kochi Ryoma Airport',
            ],
            [
                'iata_code' => 'MYJ',
                'name' => 'Matsuyama Airport',
                'iata_code_name' => 'MYJ - Matsuyama Airport',
            ],
            [
                'iata_code' => 'ITM',
                'name' => 'Osaka International Airport',
                'iata_code_name' => 'ITM - Osaka International Airport',
            ],
            [
                'iata_code' => 'TTJ',
                'name' => 'Tottori Sand Dunes Conan Airport',
                'iata_code_name' => 'TTJ - Tottori Sand Dunes Conan Airport',
            ],
            [
                'iata_code' => 'TKS',
                'name' => 'Tokushima Awaodori Airport / JMSDF Tokushima Air Base',
                'iata_code_name' => 'TKS - Tokushima Awaodori Airport / JMSDF Tokushima Air Base',
            ],
            [
                'iata_code' => 'TAK',
                'name' => 'Takamatsu Airport',
                'iata_code_name' => 'TAK - Takamatsu Airport',
            ],
            [
                'iata_code' => 'IWJ',
                'name' => 'Iwami Airport',
                'iata_code_name' => 'IWJ - Iwami Airport',
            ],
            [
                'iata_code' => 'AOJ',
                'name' => 'Aomori Airport',
                'iata_code_name' => 'AOJ - Aomori Airport',
            ],
            [
                'iata_code' => 'GAJ',
                'name' => 'Yamagata Airport',
                'iata_code_name' => 'GAJ - Yamagata Airport',
            ],
            [
                'iata_code' => 'SDS',
                'name' => 'Sado Airport',
                'iata_code_name' => 'SDS - Sado Airport',
            ],
            [
                'iata_code' => 'FKS',
                'name' => 'Fukushima Airport',
                'iata_code_name' => 'FKS - Fukushima Airport',
            ],
            [
                'iata_code' => 'HHE',
                'name' => 'JMSDF Hachinohe Air Base / Hachinohe Airport',
                'iata_code_name' => 'HHE - JMSDF Hachinohe Air Base / Hachinohe Airport',
            ],
            [
                'iata_code' => 'HNA',
                'name' => 'Iwate Hanamaki Airport',
                'iata_code_name' => 'HNA - Iwate Hanamaki Airport',
            ],
            [
                'iata_code' => 'AXT',
                'name' => 'Akita Airport',
                'iata_code_name' => 'AXT - Akita Airport',
            ],
            [
                'iata_code' => 'MSJ',
                'name' => 'Misawa Airport / Misawa Air Base',
                'iata_code_name' => 'MSJ - Misawa Airport / Misawa Air Base',
            ],
            [
                'iata_code' => 'KIJ',
                'name' => 'Niigata Airport',
                'iata_code_name' => 'KIJ - Niigata Airport',
            ],
            [
                'iata_code' => 'ONJ',
                'name' => 'Odate Noshiro Airport',
                'iata_code_name' => 'ONJ - Odate Noshiro Airport',
            ],
            [
                'iata_code' => 'SDJ',
                'name' => 'Sendai Airport',
                'iata_code_name' => 'SDJ - Sendai Airport',
            ],
            [
                'iata_code' => 'SYO',
                'name' => 'Shonai Airport',
                'iata_code_name' => 'SYO - Shonai Airport',
            ],
            [
                'iata_code' => 'NJA',
                'name' => 'JMSDF Atsugi Air Base / Naval Air Facility Atsugi',
                'iata_code_name' => 'NJA - JMSDF Atsugi Air Base / Naval Air Facility Atsugi',
            ],
            [
                'iata_code' => 'HAC',
                'name' => 'Hachijojima Airport',
                'iata_code_name' => 'HAC - Hachijojima Airport',
            ],
            [
                'iata_code' => 'OIM',
                'name' => 'Oshima Airport',
                'iata_code_name' => 'OIM - Oshima Airport',
            ],
            [
                'iata_code' => 'MYE',
                'name' => 'Miyakejima Airport',
                'iata_code_name' => 'MYE - Miyakejima Airport',
            ],
            [
                'iata_code' => 'HND',
                'name' => 'Tokyo Haneda International Airport',
                'iata_code_name' => 'HND - Tokyo Haneda International Airport',
            ],
            [
                'iata_code' => 'OKO',
                'name' => 'Yokota Air Base',
                'iata_code_name' => 'OKO - Yokota Air Base',
            ],
            [
                'iata_code' => 'MWX',
                'name' => 'Muan International Airport',
                'iata_code_name' => 'MWX - Muan International Airport',
            ],
            [
                'iata_code' => 'KWJ',
                'name' => 'Gwangju Airport',
                'iata_code_name' => 'KWJ - Gwangju Airport',
            ],
            [
                'iata_code' => 'KUV',
                'name' => 'Gunsan Airport / Gunsan Air Base',
                'iata_code_name' => 'KUV - Gunsan Airport / Gunsan Air Base',
            ],
            [
                'iata_code' => 'RSU',
                'name' => 'Yeosu Airport',
                'iata_code_name' => 'RSU - Yeosu Airport',
            ],
            [
                'iata_code' => 'KAG',
                'name' => 'Gangneung Airport (K-18)',
                'iata_code_name' => 'KAG - Gangneung Airport (K-18)',
            ],
            [
                'iata_code' => 'WJU',
                'name' => 'Wonju Airport / Hoengseong Air Base (K-38/K-46)',
                'iata_code_name' => 'WJU - Wonju Airport / Hoengseong Air Base (K-38/K-46)',
            ],
            [
                'iata_code' => 'YNY',
                'name' => 'Yangyang International Airport',
                'iata_code_name' => 'YNY - Yangyang International Airport',
            ],
            [
                'iata_code' => 'CJU',
                'name' => 'Jeju International Airport',
                'iata_code_name' => 'CJU - Jeju International Airport',
            ],
            [
                'iata_code' => 'JDG',
                'name' => 'Jeongseok Airport',
                'iata_code_name' => 'JDG - Jeongseok Airport',
            ],
            [
                'iata_code' => 'PUS',
                'name' => 'Gimhae International Airport',
                'iata_code_name' => 'PUS - Gimhae International Airport',
            ],
            [
                'iata_code' => 'HIN',
                'name' => 'Sacheon Airport / Sacheon Air Base',
                'iata_code_name' => 'HIN - Sacheon Airport / Sacheon Air Base',
            ],
            [
                'iata_code' => 'USN',
                'name' => 'Ulsan Airport',
                'iata_code_name' => 'USN - Ulsan Airport',
            ],
            [
                'iata_code' => 'ICN',
                'name' => 'Incheon International Airport',
                'iata_code_name' => 'ICN - Incheon International Airport',
            ],
            [
                'iata_code' => 'SSN',
                'name' => 'Seoul Air Base (K-16)',
                'iata_code_name' => 'SSN - Seoul Air Base (K-16)',
            ],
            [
                'iata_code' => 'OSN',
                'name' => 'Osan Air Base',
                'iata_code_name' => 'OSN - Osan Air Base',
            ],
            [
                'iata_code' => 'GMP',
                'name' => 'Gimpo International Airport',
                'iata_code_name' => 'GMP - Gimpo International Airport',
            ],
            [
                'iata_code' => 'SWU',
                'name' => 'Suwon Airport',
                'iata_code_name' => 'SWU - Suwon Airport',
            ],
            [
                'iata_code' => 'KPO',
                'name' => 'Pohang Airport (G-815/K-3)',
                'iata_code_name' => 'KPO - Pohang Airport (G-815/K-3)',
            ],
            [
                'iata_code' => 'JWO',
                'name' => 'Jungwon Air Base/Chungju Airport',
                'iata_code_name' => 'JWO - Jungwon Air Base/Chungju Airport',
            ],
            [
                'iata_code' => 'TAE',
                'name' => 'Daegu Airport',
                'iata_code_name' => 'TAE - Daegu Airport',
            ],
            [
                'iata_code' => 'CJJ',
                'name' => 'Cheongju International Airport/Cheongju Air Base (K-59/G-513)',
                'iata_code_name' => 'CJJ - Cheongju International Airport/Cheongju Air Base (K-59/G-513)',
            ],
            [
                'iata_code' => 'YEC',
                'name' => 'Yecheon Airbase',
                'iata_code_name' => 'YEC - Yecheon Airbase',
            ],
            [
                'iata_code' => 'OKA',
                'name' => 'Naha Airport / JASDF Naha Air Base',
                'iata_code_name' => 'OKA - Naha Airport / JASDF Naha Air Base',
            ],
            [
                'iata_code' => 'DNA',
                'name' => 'Kadena Air Base',
                'iata_code_name' => 'DNA - Kadena Air Base',
            ],
            [
                'iata_code' => 'ISG',
                'name' => 'New Ishigaki Airport',
                'iata_code_name' => 'ISG - New Ishigaki Airport',
            ],
            [
                'iata_code' => 'UEO',
                'name' => 'Kumejima Airport',
                'iata_code_name' => 'UEO - Kumejima Airport',
            ],
            [
                'iata_code' => 'MMD',
                'name' => 'Minamidaito Airport',
                'iata_code_name' => 'MMD - Minamidaito Airport',
            ],
            [
                'iata_code' => 'MMY',
                'name' => 'Miyako Airport',
                'iata_code_name' => 'MMY - Miyako Airport',
            ],
            [
                'iata_code' => 'IEJ',
                'name' => 'Iejima Airport',
                'iata_code_name' => 'IEJ - Iejima Airport',
            ],
            [
                'iata_code' => 'KTD',
                'name' => 'Kitadaito Airport',
                'iata_code_name' => 'KTD - Kitadaito Airport',
            ],
            [
                'iata_code' => 'SHI',
                'name' => 'Shimojishima Airport',
                'iata_code_name' => 'SHI - Shimojishima Airport',
            ],
            [
                'iata_code' => 'TRA',
                'name' => 'Tarama Airport',
                'iata_code_name' => 'TRA - Tarama Airport',
            ],
            [
                'iata_code' => 'RNJ',
                'name' => 'Yoron Airport',
                'iata_code_name' => 'RNJ - Yoron Airport',
            ],
            [
                'iata_code' => 'OGN',
                'name' => 'Yonaguni Airport',
                'iata_code_name' => 'OGN - Yonaguni Airport',
            ],
            [
                'iata_code' => 'SFS',
                'name' => 'Subic Bay International Airport / Naval Air Station Cubi Point',
                'iata_code_name' => 'SFS - Subic Bay International Airport / Naval Air Station Cubi Point',
            ],
            [
                'iata_code' => 'CRK',
                'name' => 'Clark International Airport / Clark Air Base',
                'iata_code_name' => 'CRK - Clark International Airport / Clark Air Base',
            ],
            [
                'iata_code' => 'LLC',
                'name' => 'Cagayan North International Airport',
                'iata_code_name' => 'LLC - Cagayan North International Airport',
            ],
            [
                'iata_code' => 'LAO',
                'name' => 'Laoag International Airport',
                'iata_code_name' => 'LAO - Laoag International Airport',
            ],
            [
                'iata_code' => 'DRP',
                'name' => 'Bicol International Airport',
                'iata_code_name' => 'DRP - Bicol International Airport',
            ],
            [
                'iata_code' => 'MNL',
                'name' => 'Ninoy Aquino International Airport',
                'iata_code_name' => 'MNL - Ninoy Aquino International Airport',
            ],
            [
                'iata_code' => 'SGL',
                'name' => 'Danilo Atienza Air Base',
                'iata_code_name' => 'SGL - Danilo Atienza Air Base',
            ],
            [
                'iata_code' => 'LBX',
                'name' => 'Lubang Airport',
                'iata_code_name' => 'LBX - Lubang Airport',
            ],
            [
                'iata_code' => 'AAV',
                'name' => 'Allah Valley Airport',
                'iata_code_name' => 'AAV - Allah Valley Airport',
            ],
            [
                'iata_code' => 'CBO',
                'name' => 'Cotabato (Awang) Airport',
                'iata_code_name' => 'CBO - Cotabato (Awang) Airport',
            ],
            [
                'iata_code' => 'DVO',
                'name' => 'Francisco Bangoy International Airport',
                'iata_code_name' => 'DVO - Francisco Bangoy International Airport',
            ],
            [
                'iata_code' => 'BXU',
                'name' => 'Bancasi Airport',
                'iata_code_name' => 'BXU - Bancasi Airport',
            ],
            [
                'iata_code' => 'BPH',
                'name' => 'Bislig Airport',
                'iata_code_name' => 'BPH - Bislig Airport',
            ],
            [
                'iata_code' => 'DPL',
                'name' => 'Dipolog Airport',
                'iata_code_name' => 'DPL - Dipolog Airport',
            ],
            [
                'iata_code' => 'CGM',
                'name' => 'Camiguin Airport',
                'iata_code_name' => 'CGM - Camiguin Airport',
            ],
            [
                'iata_code' => 'JOL',
                'name' => 'Jolo Airport',
                'iata_code_name' => 'JOL - Jolo Airport',
            ],
            [
                'iata_code' => 'TWT',
                'name' => 'Sanga Sanga Airport',
                'iata_code_name' => 'TWT - Sanga Sanga Airport',
            ],
            [
                'iata_code' => 'OZC',
                'name' => 'Labo Airport',
                'iata_code_name' => 'OZC - Labo Airport',
            ],
            [
                'iata_code' => 'PAG',
                'name' => 'Pagadian Airport',
                'iata_code_name' => 'PAG - Pagadian Airport',
            ],
            [
                'iata_code' => 'MXI',
                'name' => 'Mati National Airport',
                'iata_code_name' => 'MXI - Mati National Airport',
            ],
            [
                'iata_code' => 'GES',
                'name' => 'General Santos International Airport',
                'iata_code_name' => 'GES - General Santos International Airport',
            ],
            [
                'iata_code' => 'SUG',
                'name' => 'Surigao Airport',
                'iata_code_name' => 'SUG - Surigao Airport',
            ],
            [
                'iata_code' => 'TDG',
                'name' => 'Tandag Airport',
                'iata_code_name' => 'TDG - Tandag Airport',
            ],
            [
                'iata_code' => 'CGY',
                'name' => 'Laguindingan International Airport',
                'iata_code_name' => 'CGY - Laguindingan International Airport',
            ],
            [
                'iata_code' => 'ZAM',
                'name' => 'Zamboanga International Airport',
                'iata_code_name' => 'ZAM - Zamboanga International Airport',
            ],
            [
                'iata_code' => 'TAG',
                'name' => 'Bohol-Panglao International Airport',
                'iata_code_name' => 'TAG - Bohol-Panglao International Airport',
            ],
            [
                'iata_code' => 'BAG',
                'name' => 'Loakan Airport',
                'iata_code_name' => 'BAG - Loakan Airport',
            ],
            [
                'iata_code' => 'DTE',
                'name' => 'Daet Airport',
                'iata_code_name' => 'DTE - Daet Airport',
            ],
            [
                'iata_code' => 'SJI',
                'name' => 'San Jose Airport',
                'iata_code_name' => 'SJI - San Jose Airport',
            ],
            [
                'iata_code' => 'MBO',
                'name' => 'Mamburao Airport',
                'iata_code_name' => 'MBO - Mamburao Airport',
            ],
            [
                'iata_code' => 'WNP',
                'name' => 'Naga Airport',
                'iata_code_name' => 'WNP - Naga Airport',
            ],
            [
                'iata_code' => 'BSO',
                'name' => 'Basco Airport',
                'iata_code_name' => 'BSO - Basco Airport',
            ],
            [
                'iata_code' => 'BQA',
                'name' => 'Dr Juan C Angara Airport',
                'iata_code_name' => 'BQA - Dr Juan C Angara Airport',
            ],
            [
                'iata_code' => 'SFE',
                'name' => 'San Fernando Airport',
                'iata_code_name' => 'SFE - San Fernando Airport',
            ],
            [
                'iata_code' => 'TUG',
                'name' => 'Tuguegarao Airport',
                'iata_code_name' => 'TUG - Tuguegarao Airport',
            ],
            [
                'iata_code' => 'VRC',
                'name' => 'Virac Airport',
                'iata_code_name' => 'VRC - Virac Airport',
            ],
            [
                'iata_code' => 'MRQ',
                'name' => 'Marinduque Airport',
                'iata_code_name' => 'MRQ - Marinduque Airport',
            ],
            [
                'iata_code' => 'CYZ',
                'name' => 'Cauayan Airport',
                'iata_code_name' => 'CYZ - Cauayan Airport',
            ],
            [
                'iata_code' => 'TAC',
                'name' => 'Daniel Z. Romualdez Airport',
                'iata_code_name' => 'TAC - Daniel Z. Romualdez Airport',
            ],
            [
                'iata_code' => 'BCD',
                'name' => 'Bacolod-Silay Airport',
                'iata_code_name' => 'BCD - Bacolod-Silay Airport',
            ],
            [
                'iata_code' => 'CYP',
                'name' => 'Calbayog Airport',
                'iata_code_name' => 'CYP - Calbayog Airport',
            ],
            [
                'iata_code' => 'DGT',
                'name' => 'Sibulan Airport',
                'iata_code_name' => 'DGT - Sibulan Airport',
            ],
            [
                'iata_code' => 'MPH',
                'name' => 'Godofredo P. Ramos Airport',
                'iata_code_name' => 'MPH - Godofredo P. Ramos Airport',
            ],
            [
                'iata_code' => 'CRM',
                'name' => 'Catarman National Airport',
                'iata_code_name' => 'CRM - Catarman National Airport',
            ],
            [
                'iata_code' => 'ILO',
                'name' => 'Iloilo International Airport',
                'iata_code_name' => 'ILO - Iloilo International Airport',
            ],
            [
                'iata_code' => 'MBT',
                'name' => 'Moises R. Espinosa Airport',
                'iata_code_name' => 'MBT - Moises R. Espinosa Airport',
            ],
            [
                'iata_code' => 'KLO',
                'name' => 'Kalibo International Airport',
                'iata_code_name' => 'KLO - Kalibo International Airport',
            ],
            [
                'iata_code' => 'CEB',
                'name' => 'Mactan Cebu International Airport',
                'iata_code_name' => 'CEB - Mactan Cebu International Airport',
            ],
            [
                'iata_code' => 'OMC',
                'name' => 'Ormoc Airport',
                'iata_code_name' => 'OMC - Ormoc Airport',
            ],
            [
                'iata_code' => 'PPS',
                'name' => 'Puerto Princesa International Airport / PAF Antonio Bautista Air Base',
                'iata_code_name' => 'PPS - Puerto Princesa International Airport / PAF Antonio Bautista Air Base',
            ],
            [
                'iata_code' => 'RXS',
                'name' => 'Roxas Airport',
                'iata_code_name' => 'RXS - Roxas Airport',
            ],
            [
                'iata_code' => 'EUQ',
                'name' => 'Evelio Javier Airport',
                'iata_code_name' => 'EUQ - Evelio Javier Airport',
            ],
            [
                'iata_code' => 'TBH',
                'name' => 'Tugdan Airport',
                'iata_code_name' => 'TBH - Tugdan Airport',
            ],
            [
                'iata_code' => 'USU',
                'name' => 'Francisco B. Reyes (Busuanga) Airport',
                'iata_code_name' => 'USU - Francisco B. Reyes (Busuanga) Airport',
            ],
            [
                'iata_code' => 'RSI',
                'name' => 'Red Sea International Airport',
                'iata_code_name' => 'RSI - Red Sea International Airport',
            ],
            [
                'iata_code' => 'NOI',
                'name' => 'Krymsk Air Base',
                'iata_code_name' => 'NOI - Krymsk Air Base',
            ],
            [
                'iata_code' => 'LNX',
                'name' => 'Smolensk North Airport',
                'iata_code_name' => 'LNX - Smolensk North Airport',
            ],
            [
                'iata_code' => 'EIK',
                'name' => 'Yeysk Airport',
                'iata_code_name' => 'EIK - Yeysk Airport',
            ],
            [
                'iata_code' => 'COC',
                'name' => 'Comodoro Pierrestegui Airport',
                'iata_code_name' => 'COC - Comodoro Pierrestegui Airport',
            ],
            [
                'iata_code' => 'GHU',
                'name' => 'Gualeguaychu Airport',
                'iata_code_name' => 'GHU - Gualeguaychu Airport',
            ],
            [
                'iata_code' => 'PRA',
                'name' => 'General Urquiza Airport',
                'iata_code_name' => 'PRA - General Urquiza Airport',
            ],
            [
                'iata_code' => 'ROS',
                'name' => 'Rosario Islas Malvinas International Airport',
                'iata_code_name' => 'ROS - Rosario Islas Malvinas International Airport',
            ],
            [
                'iata_code' => 'SFN',
                'name' => 'Sauce Viejo Airport',
                'iata_code_name' => 'SFN - Sauce Viejo Airport',
            ],
            [
                'iata_code' => 'AEP',
                'name' => 'Jorge Newbery Airpark',
                'iata_code_name' => 'AEP - Jorge Newbery Airpark',
            ],
            [
                'iata_code' => 'COR',
                'name' => 'Ingeniero Ambrosio Taravella Airport',
                'iata_code_name' => 'COR - Ingeniero Ambrosio Taravella Airport',
            ],
            [
                'iata_code' => 'LPG',
                'name' => 'La Plata Airport',
                'iata_code_name' => 'LPG - La Plata Airport',
            ],
            [
                'iata_code' => 'EPA',
                'name' => 'El Palomar Airport',
                'iata_code_name' => 'EPA - El Palomar Airport',
            ],
            [
                'iata_code' => 'EZE',
                'name' => 'Minister Pistarini International Airport',
                'iata_code_name' => 'EZE - Minister Pistarini International Airport',
            ],
            [
                'iata_code' => 'RDS',
                'name' => 'Rincon De Los Sauces Airport',
                'iata_code_name' => 'RDS - Rincon De Los Sauces Airport',
            ],
            [
                'iata_code' => 'APZ',
                'name' => 'Zapala Airport',
                'iata_code_name' => 'APZ - Zapala Airport',
            ],
            [
                'iata_code' => 'MDZ',
                'name' => 'El Plumerillo Airport',
                'iata_code_name' => 'MDZ - El Plumerillo Airport',
            ],
            [
                'iata_code' => 'LGS',
                'name' => 'Comodoro D.R. Salom贸n Airport',
                'iata_code_name' => 'LGS - Comodoro D.R. Salom贸n Airport',
            ],
            [
                'iata_code' => 'AFA',
                'name' => 'Suboficial Ay Santiago Germano Airport',
                'iata_code_name' => 'AFA - Suboficial Ay Santiago Germano Airport',
            ],
            [
                'iata_code' => 'CTC',
                'name' => 'Coronel Felipe Varela International Airport',
                'iata_code_name' => 'CTC - Coronel Felipe Varela International Airport',
            ],
            [
                'iata_code' => 'SDE',
                'name' => 'Vicecomodoro Angel D. La Paz Aragon茅s Airport',
                'iata_code_name' => 'SDE - Vicecomodoro Angel D. La Paz Aragon茅s Airport',
            ],
            [
                'iata_code' => 'IRJ',
                'name' => 'Capitan V A Almonacid Airport',
                'iata_code_name' => 'IRJ - Capitan V A Almonacid Airport',
            ],
            [
                'iata_code' => 'RHD',
                'name' => 'Termas de R铆o Hondo international Airport',
                'iata_code_name' => 'RHD - Termas de R铆o Hondo international Airport',
            ],
            [
                'iata_code' => 'TUC',
                'name' => 'Teniente Benjamin Matienzo Airport',
                'iata_code_name' => 'TUC - Teniente Benjamin Matienzo Airport',
            ],
            [
                'iata_code' => 'UAQ',
                'name' => 'Domingo Faustino Sarmiento Airport',
                'iata_code_name' => 'UAQ - Domingo Faustino Sarmiento Airport',
            ],
            [
                'iata_code' => 'RCU',
                'name' => 'Area De Material Airport',
                'iata_code_name' => 'RCU - Area De Material Airport',
            ],
            [
                'iata_code' => 'VDR',
                'name' => 'Villa Dolores Airport',
                'iata_code_name' => 'VDR - Villa Dolores Airport',
            ],
            [
                'iata_code' => 'VME',
                'name' => 'Villa Reynolds Airport',
                'iata_code_name' => 'VME - Villa Reynolds Airport',
            ],
            [
                'iata_code' => 'LUQ',
                'name' => 'Brigadier Mayor D Cesar Raul Ojeda Airport',
                'iata_code_name' => 'LUQ - Brigadier Mayor D Cesar Raul Ojeda Airport',
            ],
            [
                'iata_code' => 'CNQ',
                'name' => 'Corrientes Airport',
                'iata_code_name' => 'CNQ - Corrientes Airport',
            ],
            [
                'iata_code' => 'RES',
                'name' => 'Resistencia International Airport',
                'iata_code_name' => 'RES - Resistencia International Airport',
            ],
            [
                'iata_code' => 'FMA',
                'name' => 'Formosa National Airport',
                'iata_code_name' => 'FMA - Formosa National Airport',
            ],
            [
                'iata_code' => 'IGR',
                'name' => 'Cataratas Del Iguaz煤 International Airport',
                'iata_code_name' => 'IGR - Cataratas Del Iguaz煤 International Airport',
            ],
            [
                'iata_code' => 'AOL',
                'name' => 'Paso De Los Libres Airport',
                'iata_code_name' => 'AOL - Paso De Los Libres Airport',
            ],
            [
                'iata_code' => 'MCS',
                'name' => 'Monte Caseros Airport',
                'iata_code_name' => 'MCS - Monte Caseros Airport',
            ],
            [
                'iata_code' => 'PSS',
                'name' => 'Libertador Gral D Jose De San Martin Airport',
                'iata_code_name' => 'PSS - Libertador Gral D Jose De San Martin Airport',
            ],
            [
                'iata_code' => 'SLA',
                'name' => 'Martin Miguel De Guemes International Airport',
                'iata_code_name' => 'SLA - Martin Miguel De Guemes International Airport',
            ],
            [
                'iata_code' => 'JUJ',
                'name' => 'Gobernador Horacio Guzman International Airport',
                'iata_code_name' => 'JUJ - Gobernador Horacio Guzman International Airport',
            ],
            [
                'iata_code' => 'ORA',
                'name' => 'Or谩n Airport',
                'iata_code_name' => 'ORA - Or谩n Airport',
            ],
            [
                'iata_code' => 'TTG',
                'name' => 'General Enrique Mosconi Airport',
                'iata_code_name' => 'TTG - General Enrique Mosconi Airport',
            ],
            [
                'iata_code' => 'OYA',
                'name' => 'Goya Airport',
                'iata_code_name' => 'OYA - Goya Airport',
            ],
            [
                'iata_code' => 'RCQ',
                'name' => 'Reconquista Airport',
                'iata_code_name' => 'RCQ - Reconquista Airport',
            ],
            [
                'iata_code' => 'UZU',
                'name' => 'Curuzu Cuatia Airport',
                'iata_code_name' => 'UZU - Curuzu Cuatia Airport',
            ],
            [
                'iata_code' => 'EHL',
                'name' => 'El Bols贸n Airfield',
                'iata_code_name' => 'EHL - El Bols贸n Airfield',
            ],
            [
                'iata_code' => 'CRD',
                'name' => 'General E. Mosconi Airport',
                'iata_code_name' => 'CRD - General E. Mosconi Airport',
            ],
            [
                'iata_code' => 'EQS',
                'name' => 'Esquel Brigadier Antonio Parodi International Airport',
                'iata_code_name' => 'EQS - Esquel Brigadier Antonio Parodi International Airport',
            ],
            [
                'iata_code' => 'LHS',
                'name' => 'Las Heras Airport',
                'iata_code_name' => 'LHS - Las Heras Airport',
            ],
            [
                'iata_code' => 'REL',
                'name' => 'Almirante Marco Andres Zar Airport',
                'iata_code_name' => 'REL - Almirante Marco Andres Zar Airport',
            ],
            [
                'iata_code' => 'VDM',
                'name' => 'Gobernador Castello Airport',
                'iata_code_name' => 'VDM - Gobernador Castello Airport',
            ],
            [
                'iata_code' => 'PMY',
                'name' => 'El Tehuelche Airport',
                'iata_code_name' => 'PMY - El Tehuelche Airport',
            ],
            [
                'iata_code' => 'FTE',
                'name' => 'El Calafate - Commander Armando Tola International Airport',
                'iata_code_name' => 'FTE - El Calafate - Commander Armando Tola International Airport',
            ],
            [
                'iata_code' => 'PUD',
                'name' => 'Puerto Deseado Airport',
                'iata_code_name' => 'PUD - Puerto Deseado Airport',
            ],
            [
                'iata_code' => 'RGA',
                'name' => 'Gobernador Ram贸n Trejo Noel International Airport',
                'iata_code_name' => 'RGA - Gobernador Ram贸n Trejo Noel International Airport',
            ],
            [
                'iata_code' => 'RGL',
                'name' => 'Piloto Civil N. Fern谩ndez Airport',
                'iata_code_name' => 'RGL - Piloto Civil N. Fern谩ndez Airport',
            ],
            [
                'iata_code' => 'USH',
                'name' => 'Ushuaia - Malvinas Argentinas International Airport',
                'iata_code_name' => 'USH - Ushuaia - Malvinas Argentinas International Airport',
            ],
            [
                'iata_code' => 'ULA',
                'name' => 'Capitan D Daniel Vazquez Airport',
                'iata_code_name' => 'ULA - Capitan D Daniel Vazquez Airport',
            ],
            [
                'iata_code' => 'PMQ',
                'name' => 'Perito Moreno Jalil Hamer Airport',
                'iata_code_name' => 'PMQ - Perito Moreno Jalil Hamer Airport',
            ],
            [
                'iata_code' => 'RZA',
                'name' => 'Santa Cruz Airport',
                'iata_code_name' => 'RZA - Santa Cruz Airport',
            ],
            [
                'iata_code' => 'BHI',
                'name' => 'Comandante Espora Airport',
                'iata_code_name' => 'BHI - Comandante Espora Airport',
            ],
            [
                'iata_code' => 'GPO',
                'name' => 'General Pico Airport',
                'iata_code_name' => 'GPO - General Pico Airport',
            ],
            [
                'iata_code' => 'OYO',
                'name' => 'Tres Arroyos Airport',
                'iata_code_name' => 'OYO - Tres Arroyos Airport',
            ],
            [
                'iata_code' => 'SST',
                'name' => 'Santa Teresita Airport',
                'iata_code_name' => 'SST - Santa Teresita Airport',
            ],
            [
                'iata_code' => 'MDQ',
                'name' => '脕stor Piazzola International Airport',
                'iata_code_name' => 'MDQ - 脕stor Piazzola International Airport',
            ],
            [
                'iata_code' => 'NQN',
                'name' => 'Presidente Peron Airport',
                'iata_code_name' => 'NQN - Presidente Peron Airport',
            ],
            [
                'iata_code' => 'NEC',
                'name' => 'Necochea Airport',
                'iata_code_name' => 'NEC - Necochea Airport',
            ],
            [
                'iata_code' => 'PEH',
                'name' => 'Comodoro Pedro Zanni Airport',
                'iata_code_name' => 'PEH - Comodoro Pedro Zanni Airport',
            ],
            [
                'iata_code' => 'RSA',
                'name' => 'Santa Rosa Airport',
                'iata_code_name' => 'RSA - Santa Rosa Airport',
            ],
            [
                'iata_code' => 'BRC',
                'name' => 'San Carlos de Bariloche Airport',
                'iata_code_name' => 'BRC - San Carlos de Bariloche Airport',
            ],
            [
                'iata_code' => 'TDL',
                'name' => 'H茅roes de Malvinas Airport',
                'iata_code_name' => 'TDL - H茅roes de Malvinas Airport',
            ],
            [
                'iata_code' => 'VLG',
                'name' => 'Villa Gesell Airport',
                'iata_code_name' => 'VLG - Villa Gesell Airport',
            ],
            [
                'iata_code' => 'CUT',
                'name' => 'Cutral-Co Airport',
                'iata_code_name' => 'CUT - Cutral-Co Airport',
            ],
            [
                'iata_code' => 'CPC',
                'name' => 'Aviador C. Campos Airport',
                'iata_code_name' => 'CPC - Aviador C. Campos Airport',
            ],
            [
                'iata_code' => 'CDJ',
                'name' => 'Concei莽茫o do Araguaia Airport',
                'iata_code_name' => 'CDJ - Concei莽茫o do Araguaia Airport',
            ],
            [
                'iata_code' => 'ARX',
                'name' => 'Aracati Drag茫o do Mar Regional Airport',
                'iata_code_name' => 'ARX - Aracati Drag茫o do Mar Regional Airport',
            ],
            [
                'iata_code' => 'JTC',
                'name' => 'Bauru/Arealva鈥揗oussa Nakhal Tobias State Airport',
                'iata_code_name' => 'JTC - Bauru/Arealva鈥揗oussa Nakhal Tobias State Airport',
            ],
            [
                'iata_code' => 'AQA',
                'name' => 'Araraquara Airport',
                'iata_code_name' => 'AQA - Araraquara Airport',
            ],
            [
                'iata_code' => 'AJU',
                'name' => 'Aracaju - Santa Maria International Airport',
                'iata_code_name' => 'AJU - Aracaju - Santa Maria International Airport',
            ],
            [
                'iata_code' => 'AFL',
                'name' => 'Piloto Osvaldo Marques Dias Airport',
                'iata_code_name' => 'AFL - Piloto Osvaldo Marques Dias Airport',
            ],
            [
                'iata_code' => 'ARU',
                'name' => 'Ara莽atuba Airport',
                'iata_code_name' => 'ARU - Ara莽atuba Airport',
            ],
            [
                'iata_code' => 'AAX',
                'name' => 'Romeu Zema Airport',
                'iata_code_name' => 'AAX - Romeu Zema Airport',
            ],
            [
                'iata_code' => 'BEL',
                'name' => 'Val de Cans/J煤lio Cezar Ribeiro International Airport',
                'iata_code_name' => 'BEL - Val de Cans/J煤lio Cezar Ribeiro International Airport',
            ],
            [
                'iata_code' => 'BGX',
                'name' => 'Comandante Gustavo Kraemer Airport',
                'iata_code_name' => 'BGX - Comandante Gustavo Kraemer Airport',
            ],
            [
                'iata_code' => 'PLU',
                'name' => 'Pampulha - Carlos Drummond de Andrade Airport',
                'iata_code_name' => 'PLU - Pampulha - Carlos Drummond de Andrade Airport',
            ],
            [
                'iata_code' => 'BFH',
                'name' => 'Bacacheri Airport',
                'iata_code_name' => 'BFH - Bacacheri Airport',
            ],
            [
                'iata_code' => 'BSB',
                'name' => 'Presidente Juscelino Kubitschek International Airport',
                'iata_code_name' => 'BSB - Presidente Juscelino Kubitschek International Airport',
            ],
            [
                'iata_code' => 'BAT',
                'name' => 'Chafei Amsei Airport',
                'iata_code_name' => 'BAT - Chafei Amsei Airport',
            ],
            [
                'iata_code' => 'BVB',
                'name' => 'Atlas Brasil Cantanhede Airport',
                'iata_code_name' => 'BVB - Atlas Brasil Cantanhede Airport',
            ],
            [
                'iata_code' => 'BPG',
                'name' => 'Barra do Gar莽as Airport',
                'iata_code_name' => 'BPG - Barra do Gar莽as Airport',
            ],
            [
                'iata_code' => 'BZC',
                'name' => 'Umberto Modiano Airport',
                'iata_code_name' => 'BZC - Umberto Modiano Airport',
            ],
            [
                'iata_code' => 'CAC',
                'name' => 'Coronel Adalberto Mendes da Silva Airport',
                'iata_code_name' => 'CAC - Coronel Adalberto Mendes da Silva Airport',
            ],
            [
                'iata_code' => 'CNF',
                'name' => 'Tancredo Neves International Airport',
                'iata_code_name' => 'CNF - Tancredo Neves International Airport',
            ],
            [
                'iata_code' => 'CGR',
                'name' => 'Campo Grande Airport',
                'iata_code_name' => 'CGR - Campo Grande Airport',
            ],
            [
                'iata_code' => 'XAP',
                'name' => 'Serafin Enoss Bertaso Airport',
                'iata_code_name' => 'XAP - Serafin Enoss Bertaso Airport',
            ],
            [
                'iata_code' => 'CLN',
                'name' => 'Brig. Lysias Augusto Rodrigues Airport',
                'iata_code_name' => 'CLN - Brig. Lysias Augusto Rodrigues Airport',
            ],
            [
                'iata_code' => 'CKS',
                'name' => 'Caraj谩s Airport',
                'iata_code_name' => 'CKS - Caraj谩s Airport',
            ],
            [
                'iata_code' => 'CCM',
                'name' => 'Forquilhinha - Crici煤ma  Airport',
                'iata_code_name' => 'CCM - Forquilhinha - Crici煤ma  Airport',
            ],
            [
                'iata_code' => 'QNS',
                'name' => 'Canoas Air Force Base',
                'iata_code_name' => 'QNS - Canoas Air Force Base',
            ],
            [
                'iata_code' => 'CAW',
                'name' => 'Bartolomeu Lisandro Airport',
                'iata_code_name' => 'CAW - Bartolomeu Lisandro Airport',
            ],
            [
                'iata_code' => 'CMG',
                'name' => 'Corumb谩 International Airport',
                'iata_code_name' => 'CMG - Corumb谩 International Airport',
            ],
            [
                'iata_code' => 'CWB',
                'name' => 'Afonso Pena Airport',
                'iata_code_name' => 'CWB - Afonso Pena Airport',
            ],
            [
                'iata_code' => 'CRQ',
                'name' => 'Caravelas Airport',
                'iata_code_name' => 'CRQ - Caravelas Airport',
            ],
            [
                'iata_code' => 'CXJ',
                'name' => 'Hugo Cantergiani Regional Airport',
                'iata_code_name' => 'CXJ - Hugo Cantergiani Regional Airport',
            ],
            [
                'iata_code' => 'CGB',
                'name' => 'Marechal Rondon Airport',
                'iata_code_name' => 'CGB - Marechal Rondon Airport',
            ],
            [
                'iata_code' => 'CZS',
                'name' => 'Cruzeiro do Sul Airport',
                'iata_code_name' => 'CZS - Cruzeiro do Sul Airport',
            ],
            [
                'iata_code' => 'PPB',
                'name' => 'Presidente Prudente Airport',
                'iata_code_name' => 'PPB - Presidente Prudente Airport',
            ],
            [
                'iata_code' => 'MAO',
                'name' => 'Eduardo Gomes International Airport',
                'iata_code_name' => 'MAO - Eduardo Gomes International Airport',
            ],
            [
                'iata_code' => 'JCR',
                'name' => 'Jacareacanga Airport',
                'iata_code_name' => 'JCR - Jacareacanga Airport',
            ],
            [
                'iata_code' => 'IGU',
                'name' => 'Cataratas International Airport',
                'iata_code_name' => 'IGU - Cataratas International Airport',
            ],
            [
                'iata_code' => 'FLN',
                'name' => 'Herc铆lio Luz International Airport',
                'iata_code_name' => 'FLN - Herc铆lio Luz International Airport',
            ],
            [
                'iata_code' => 'FEN',
                'name' => 'Fernando de Noronha Airport',
                'iata_code_name' => 'FEN - Fernando de Noronha Airport',
            ],
            [
                'iata_code' => 'FOR',
                'name' => 'Pinto Martins International Airport',
                'iata_code_name' => 'FOR - Pinto Martins International Airport',
            ],
            [
                'iata_code' => 'GIG',
                'name' => 'Rio Gale茫o 鈥?Tom Jobim International Airport',
                'iata_code_name' => 'GIG - Rio Gale茫o 鈥?Tom Jobim International Airport',
            ],
            [
                'iata_code' => 'GJM',
                'name' => 'Guajar谩-Mirim Airport',
                'iata_code_name' => 'GJM - Guajar谩-Mirim Airport',
            ],
            [
                'iata_code' => 'GYN',
                'name' => 'Santa Genoveva Airport',
                'iata_code_name' => 'GYN - Santa Genoveva Airport',
            ],
            [
                'iata_code' => 'GRU',
                'name' => 'Guarulhos - Governador Andr茅 Franco Montoro International Airport',
                'iata_code_name' => 'GRU - Guarulhos - Governador Andr茅 Franco Montoro International Airport',
            ],
            [
                'iata_code' => 'GVR',
                'name' => 'Coronel Altino Machado Airport',
                'iata_code_name' => 'GVR - Coronel Altino Machado Airport',
            ],
            [
                'iata_code' => 'GUJ',
                'name' => 'Edu Chaves Field',
                'iata_code_name' => 'GUJ - Edu Chaves Field',
            ],
            [
                'iata_code' => 'ATM',
                'name' => 'Altamira Interstate Airport',
                'iata_code_name' => 'ATM - Altamira Interstate Airport',
            ],
            [
                'iata_code' => 'ITA',
                'name' => 'Itacoatiara Airport',
                'iata_code_name' => 'ITA - Itacoatiara Airport',
            ],
            [
                'iata_code' => 'ITB',
                'name' => 'Itaituba Airport',
                'iata_code_name' => 'ITB - Itaituba Airport',
            ],
            [
                'iata_code' => 'IOS',
                'name' => 'Bahia - Jorge Amado Airport',
                'iata_code_name' => 'IOS - Bahia - Jorge Amado Airport',
            ],
            [
                'iata_code' => 'IPN',
                'name' => 'Usiminas Airport',
                'iata_code_name' => 'IPN - Usiminas Airport',
            ],
            [
                'iata_code' => 'IMP',
                'name' => 'Prefeito Renato Moreira Airport',
                'iata_code_name' => 'IMP - Prefeito Renato Moreira Airport',
            ],
            [
                'iata_code' => 'JJD',
                'name' => 'Comandante Ariston Pessoa Airport',
                'iata_code_name' => 'JJD - Comandante Ariston Pessoa Airport',
            ],
            [
                'iata_code' => 'JDF',
                'name' => 'Francisco de Assis Airport',
                'iata_code_name' => 'JDF - Francisco de Assis Airport',
            ],
            [
                'iata_code' => 'JHF',
                'name' => 'S茫o Paulo Catarina Executive Airport',
                'iata_code_name' => 'JHF - S茫o Paulo Catarina Executive Airport',
            ],
            [
                'iata_code' => 'JPA',
                'name' => 'Presidente Castro Pinto International Airport',
                'iata_code_name' => 'JPA - Presidente Castro Pinto International Airport',
            ],
            [
                'iata_code' => 'JOI',
                'name' => 'Lauro Carneiro de Loyola Airport',
                'iata_code_name' => 'JOI - Lauro Carneiro de Loyola Airport',
            ],
            [
                'iata_code' => 'CPV',
                'name' => 'Presidente Jo茫o Suassuna Airport',
                'iata_code_name' => 'CPV - Presidente Jo茫o Suassuna Airport',
            ],
            [
                'iata_code' => 'VCP',
                'name' => 'Viracopos International Airport',
                'iata_code_name' => 'VCP - Viracopos International Airport',
            ],
            [
                'iata_code' => 'LAJ',
                'name' => 'Lages Airport',
                'iata_code_name' => 'LAJ - Lages Airport',
            ],
            [
                'iata_code' => 'LIP',
                'name' => 'Lins Airport',
                'iata_code_name' => 'LIP - Lins Airport',
            ],
            [
                'iata_code' => 'LDB',
                'name' => 'Governor Jos茅 Richa Airport',
                'iata_code_name' => 'LDB - Governor Jos茅 Richa Airport',
            ],
            [
                'iata_code' => 'LAZ',
                'name' => 'Bom Jesus da Lapa Airport',
                'iata_code_name' => 'LAZ - Bom Jesus da Lapa Airport',
            ],
            [
                'iata_code' => 'MAB',
                'name' => 'Jo茫o Correa da Rocha Airport',
                'iata_code_name' => 'MAB - Jo茫o Correa da Rocha Airport',
            ],
            [
                'iata_code' => 'MQH',
                'name' => 'Mina莽u Airport',
                'iata_code_name' => 'MQH - Mina莽u Airport',
            ],
            [
                'iata_code' => 'MEU',
                'name' => 'Monte Dourado - Serra do Are茫o Airport',
                'iata_code_name' => 'MEU - Monte Dourado - Serra do Are茫o Airport',
            ],
            [
                'iata_code' => 'MEA',
                'name' => 'Maca茅 Benedito Lacerda Airport',
                'iata_code_name' => 'MEA - Maca茅 Benedito Lacerda Airport',
            ],
            [
                'iata_code' => 'MGF',
                'name' => 'Regional de Maring谩 - S铆lvio Name J煤nior Airport',
                'iata_code_name' => 'MGF - Regional de Maring谩 - S铆lvio Name J煤nior Airport',
            ],
            [
                'iata_code' => 'MOC',
                'name' => 'M谩rio Ribeiro Airport',
                'iata_code_name' => 'MOC - M谩rio Ribeiro Airport',
            ],
            [
                'iata_code' => 'MII',
                'name' => 'Frank Miloye Milenkowichi鈥揗ar铆lia State Airport',
                'iata_code_name' => 'MII - Frank Miloye Milenkowichi鈥揗ar铆lia State Airport',
            ],
            [
                'iata_code' => 'PLL',
                'name' => 'Ponta Pelada Airport / Manaus Air Base',
                'iata_code_name' => 'PLL - Ponta Pelada Airport / Manaus Air Base',
            ],
            [
                'iata_code' => 'MCZ',
                'name' => 'Zumbi dos Palmares Airport',
                'iata_code_name' => 'MCZ - Zumbi dos Palmares Airport',
            ],
            [
                'iata_code' => 'MCP',
                'name' => 'Macap谩 - Alberto Alcolumbre International Airport',
                'iata_code_name' => 'MCP - Macap谩 - Alberto Alcolumbre International Airport',
            ],
            [
                'iata_code' => 'MVF',
                'name' => 'Dix-Sept Rosado Airport',
                'iata_code_name' => 'MVF - Dix-Sept Rosado Airport',
            ],
            [
                'iata_code' => 'RTE',
                'name' => 'Campo de Marte Airport',
                'iata_code_name' => 'RTE - Campo de Marte Airport',
            ],
            [
                'iata_code' => 'MNX',
                'name' => 'Manicor茅 Airport',
                'iata_code_name' => 'MNX - Manicor茅 Airport',
            ],
            [
                'iata_code' => 'NVT',
                'name' => 'Ministro Victor Konder International Airport',
                'iata_code_name' => 'NVT - Ministro Victor Konder International Airport',
            ],
            [
                'iata_code' => 'GEL',
                'name' => 'Santo 脗ngelo Airport',
                'iata_code_name' => 'GEL - Santo 脗ngelo Airport',
            ],
            [
                'iata_code' => 'OYK',
                'name' => 'Oiapoque Airport',
                'iata_code_name' => 'OYK - Oiapoque Airport',
            ],
            [
                'iata_code' => 'POA',
                'name' => 'Salgado Filho International Airport',
                'iata_code_name' => 'POA - Salgado Filho International Airport',
            ],
            [
                'iata_code' => 'PHB',
                'name' => 'Parna铆ba - Prefeito Doutor Jo茫o Silva Filho International Airport',
                'iata_code_name' => 'PHB - Parna铆ba - Prefeito Doutor Jo茫o Silva Filho International Airport',
            ],
            [
                'iata_code' => 'POO',
                'name' => 'Po莽os de Caldas - Embaixador Walther Moreira Salles Airport',
                'iata_code_name' => 'POO - Po莽os de Caldas - Embaixador Walther Moreira Salles Airport',
            ],
            [
                'iata_code' => 'PFB',
                'name' => 'Lauro Kurtz Airport',
                'iata_code_name' => 'PFB - Lauro Kurtz Airport',
            ],
            [
                'iata_code' => 'PGZ',
                'name' => 'Ponta Grossa Airport - Comandante Antonio Amilton Beraldo',
                'iata_code_name' => 'PGZ - Ponta Grossa Airport - Comandante Antonio Amilton Beraldo',
            ],
            [
                'iata_code' => 'PMW',
                'name' => 'Brigadeiro Lysias Rodrigues Airport',
                'iata_code_name' => 'PMW - Brigadeiro Lysias Rodrigues Airport',
            ],
            [
                'iata_code' => 'PET',
                'name' => 'Jo茫o Sim玫es Lopes Neto International Airport',
                'iata_code_name' => 'PET - Jo茫o Sim玫es Lopes Neto International Airport',
            ],
            [
                'iata_code' => 'PNZ',
                'name' => 'Senador Nilo Coelho Airport',
                'iata_code_name' => 'PNZ - Senador Nilo Coelho Airport',
            ],
            [
                'iata_code' => 'PNB',
                'name' => 'Porto Nacional Airport',
                'iata_code_name' => 'PNB - Porto Nacional Airport',
            ],
            [
                'iata_code' => 'PMG',
                'name' => 'Ponta Por茫 Airport',
                'iata_code_name' => 'PMG - Ponta Por茫 Airport',
            ],
            [
                'iata_code' => 'BPS',
                'name' => 'Porto Seguro Airport',
                'iata_code_name' => 'BPS - Porto Seguro Airport',
            ],
            [
                'iata_code' => 'PVH',
                'name' => 'Governador Jorge Teixeira de Oliveira Airport',
                'iata_code_name' => 'PVH - Governador Jorge Teixeira de Oliveira Airport',
            ],
            [
                'iata_code' => 'RBR',
                'name' => 'Rio Branco-Pl谩cido de Castro International Airport',
                'iata_code_name' => 'RBR - Rio Branco-Pl谩cido de Castro International Airport',
            ],
            [
                'iata_code' => 'ROO',
                'name' => 'Maestro Marinho Franco Airport',
                'iata_code_name' => 'ROO - Maestro Marinho Franco Airport',
            ],
            [
                'iata_code' => 'REC',
                'name' => 'Recife/Guararapes - Gilberto Freyre International Airport',
                'iata_code_name' => 'REC - Recife/Guararapes - Gilberto Freyre International Airport',
            ],
            [
                'iata_code' => 'SDU',
                'name' => 'Santos Dumont Airport',
                'iata_code_name' => 'SDU - Santos Dumont Airport',
            ],
            [
                'iata_code' => 'RAO',
                'name' => 'Leite Lopes Airport',
                'iata_code_name' => 'RAO - Leite Lopes Airport',
            ],
            [
                'iata_code' => 'SNZ',
                'name' => 'Santa Cruz Air Force Base',
                'iata_code_name' => 'SNZ - Santa Cruz Air Force Base',
            ],
            [
                'iata_code' => 'NAT',
                'name' => 'S茫o Gon莽alo do Amarante - Governador Alu铆zio Alves International Airport',
                'iata_code_name' => 'NAT - S茫o Gon莽alo do Amarante - Governador Alu铆zio Alves International Airport',
            ],
            [
                'iata_code' => 'SJK',
                'name' => 'Professor Urbano Ernesto Stumpf Airport',
                'iata_code_name' => 'SJK - Professor Urbano Ernesto Stumpf Airport',
            ],
            [
                'iata_code' => 'SLZ',
                'name' => 'Marechal Cunha Machado International Airport',
                'iata_code_name' => 'SLZ - Marechal Cunha Machado International Airport',
            ],
            [
                'iata_code' => 'RIA',
                'name' => 'Santa Maria Airport',
                'iata_code_name' => 'RIA - Santa Maria Airport',
            ],
            [
                'iata_code' => 'STM',
                'name' => 'Santar茅m - Maestro Wilson Fonseca International Airport',
                'iata_code_name' => 'STM - Santar茅m - Maestro Wilson Fonseca International Airport',
            ],
            [
                'iata_code' => 'CGH',
                'name' => 'Congonhas Airport',
                'iata_code_name' => 'CGH - Congonhas Airport',
            ],
            [
                'iata_code' => 'SJP',
                'name' => 'Prof. Eribelto Manoel Reino State Airport',
                'iata_code_name' => 'SJP - Prof. Eribelto Manoel Reino State Airport',
            ],
            [
                'iata_code' => 'SSZ',
                'name' => 'Santos Nero Moura Air Base / Guaruj谩 Airport',
                'iata_code_name' => 'SSZ - Santos Nero Moura Air Base / Guaruj谩 Airport',
            ],
            [
                'iata_code' => 'SSA',
                'name' => 'Deputado Luiz Eduardo Magalh茫es International Airport',
                'iata_code_name' => 'SSA - Deputado Luiz Eduardo Magalh茫es International Airport',
            ],
            [
                'iata_code' => 'TMT',
                'name' => 'Trombetas Airport',
                'iata_code_name' => 'TMT - Trombetas Airport',
            ],
            [
                'iata_code' => 'THE',
                'name' => 'Senador Petr么nio Portela Airport',
                'iata_code_name' => 'THE - Senador Petr么nio Portela Airport',
            ],
            [
                'iata_code' => 'TFF',
                'name' => 'Tef茅 Airport',
                'iata_code_name' => 'TFF - Tef茅 Airport',
            ],
            [
                'iata_code' => 'TRQ',
                'name' => 'Tarauac谩 Airport',
                'iata_code_name' => 'TRQ - Tarauac谩 Airport',
            ],
            [
                'iata_code' => 'TEC',
                'name' => 'Tel锚maco Borba Airport',
                'iata_code_name' => 'TEC - Tel锚maco Borba Airport',
            ],
            [
                'iata_code' => 'TBT',
                'name' => 'Tabatinga Airport',
                'iata_code_name' => 'TBT - Tabatinga Airport',
            ],
            [
                'iata_code' => 'TUR',
                'name' => 'Tucuru铆 Airport',
                'iata_code_name' => 'TUR - Tucuru铆 Airport',
            ],
            [
                'iata_code' => 'SJL',
                'name' => 'S茫o Gabriel da Cachoeira Airport',
                'iata_code_name' => 'SJL - S茫o Gabriel da Cachoeira Airport',
            ],
            [
                'iata_code' => 'PAV',
                'name' => 'Paulo Afonso Airport',
                'iata_code_name' => 'PAV - Paulo Afonso Airport',
            ],
            [
                'iata_code' => 'URG',
                'name' => 'Rubem Berta Airport',
                'iata_code_name' => 'URG - Rubem Berta Airport',
            ],
            [
                'iata_code' => 'UDI',
                'name' => 'Ten. Cel. Aviador C茅sar Bombonato Airport',
                'iata_code_name' => 'UDI - Ten. Cel. Aviador C茅sar Bombonato Airport',
            ],
            [
                'iata_code' => 'UBA',
                'name' => 'M谩rio de Almeida Franco Airport',
                'iata_code_name' => 'UBA - M谩rio de Almeida Franco Airport',
            ],
            [
                'iata_code' => 'VAG',
                'name' => 'Major Brigadeiro Trompowsky Airport',
                'iata_code_name' => 'VAG - Major Brigadeiro Trompowsky Airport',
            ],
            [
                'iata_code' => 'BVH',
                'name' => 'Brigadeiro Camar茫o Airport',
                'iata_code_name' => 'BVH - Brigadeiro Camar茫o Airport',
            ],
            [
                'iata_code' => 'VIX',
                'name' => 'Eurico de Aguiar Salles Airport',
                'iata_code_name' => 'VIX - Eurico de Aguiar Salles Airport',
            ],
            [
                'iata_code' => 'QPS',
                'name' => 'Campo Fontenelle',
                'iata_code_name' => 'QPS - Campo Fontenelle',
            ],
            [
                'iata_code' => 'IZA',
                'name' => 'Presidente Itamar Franco Airport',
                'iata_code_name' => 'IZA - Presidente Itamar Franco Airport',
            ],
            [
                'iata_code' => 'ARI',
                'name' => 'Chacalluta Airport',
                'iata_code_name' => 'ARI - Chacalluta Airport',
            ],
            [
                'iata_code' => 'CPO',
                'name' => 'Desierto de Atacama Airport',
                'iata_code_name' => 'CPO - Desierto de Atacama Airport',
            ],
            [
                'iata_code' => 'BBA',
                'name' => 'Balmaceda Airport',
                'iata_code_name' => 'BBA - Balmaceda Airport',
            ],
            [
                'iata_code' => 'TOQ',
                'name' => 'Barriles Airport',
                'iata_code_name' => 'TOQ - Barriles Airport',
            ],
            [
                'iata_code' => 'CCH',
                'name' => 'Chile Chico Airport',
                'iata_code_name' => 'CCH - Chile Chico Airport',
            ],
            [
                'iata_code' => 'CJC',
                'name' => 'El Loa Airport',
                'iata_code_name' => 'CJC - El Loa Airport',
            ],
            [
                'iata_code' => 'YAI',
                'name' => 'Gral. Bernardo O麓Higgins Airport',
                'iata_code_name' => 'YAI - Gral. Bernardo O麓Higgins Airport',
            ],
            [
                'iata_code' => 'PUQ',
                'name' => 'President Carlos Iba帽ez del Campo International Airport',
                'iata_code_name' => 'PUQ - President Carlos Iba帽ez del Campo International Airport',
            ],
            [
                'iata_code' => 'GXQ',
                'name' => 'Teniente Vidal Airport',
                'iata_code_name' => 'GXQ - Teniente Vidal Airport',
            ],
            [
                'iata_code' => 'IQQ',
                'name' => 'Diego Aracena Airport',
                'iata_code_name' => 'IQQ - Diego Aracena Airport',
            ],
            [
                'iata_code' => 'SCL',
                'name' => 'Comodoro Arturo Merino Ben铆tez International Airport',
                'iata_code_name' => 'SCL - Comodoro Arturo Merino Ben铆tez International Airport',
            ],
            [
                'iata_code' => 'ESR',
                'name' => 'Ricardo Garc铆a Posada Airport',
                'iata_code_name' => 'ESR - Ricardo Garc铆a Posada Airport',
            ],
            [
                'iata_code' => 'ANF',
                'name' => 'Andr茅s Sabella G谩lvez International Airport',
                'iata_code_name' => 'ANF - Andr茅s Sabella G谩lvez International Airport',
            ],
            [
                'iata_code' => 'WPR',
                'name' => 'Captain Fuentes Martinez Airport',
                'iata_code_name' => 'WPR - Captain Fuentes Martinez Airport',
            ],
            [
                'iata_code' => 'WPU',
                'name' => 'Guardia Marina Za帽artu Airport',
                'iata_code_name' => 'WPU - Guardia Marina Za帽artu Airport',
            ],
            [
                'iata_code' => 'LGR',
                'name' => 'Cochrane Airport',
                'iata_code_name' => 'LGR - Cochrane Airport',
            ],
            [
                'iata_code' => 'CCP',
                'name' => 'Carriel Sur Airport',
                'iata_code_name' => 'CCP - Carriel Sur Airport',
            ],
            [
                'iata_code' => 'IPC',
                'name' => 'Mataveri Airport',
                'iata_code_name' => 'IPC - Mataveri Airport',
            ],
            [
                'iata_code' => 'ZOS',
                'name' => 'Ca帽al Bajo Carlos Hott Siebert Airport',
                'iata_code_name' => 'ZOS - Ca帽al Bajo Carlos Hott Siebert Airport',
            ],
            [
                'iata_code' => 'VLR',
                'name' => 'Vallenar Airport',
                'iata_code_name' => 'VLR - Vallenar Airport',
            ],
            [
                'iata_code' => 'PNT',
                'name' => 'Lieutenant Julio Gallardo Airport',
                'iata_code_name' => 'PNT - Lieutenant Julio Gallardo Airport',
            ],
            [
                'iata_code' => 'ZCO',
                'name' => 'La Araucan铆a Airport',
                'iata_code_name' => 'ZCO - La Araucan铆a Airport',
            ],
            [
                'iata_code' => 'CNR',
                'name' => 'Cha帽aral Airport',
                'iata_code_name' => 'CNR - Cha帽aral Airport',
            ],
            [
                'iata_code' => 'LSC',
                'name' => 'La Florida Airport',
                'iata_code_name' => 'LSC - La Florida Airport',
            ],
            [
                'iata_code' => 'PZS',
                'name' => 'Maquehue Airport',
                'iata_code_name' => 'PZS - Maquehue Airport',
            ],
            [
                'iata_code' => 'PMC',
                'name' => 'El Tepual Airport',
                'iata_code_name' => 'PMC - El Tepual Airport',
            ],
            [
                'iata_code' => 'TLX',
                'name' => 'Panguilemo Airport',
                'iata_code_name' => 'TLX - Panguilemo Airport',
            ],
            [
                'iata_code' => 'WCH',
                'name' => 'Nuevo Chait茅n Airport',
                'iata_code_name' => 'WCH - Nuevo Chait茅n Airport',
            ],
            [
                'iata_code' => 'ZIC',
                'name' => 'Victoria Airport',
                'iata_code_name' => 'ZIC - Victoria Airport',
            ],
            [
                'iata_code' => 'TTC',
                'name' => 'Las Breas Airport',
                'iata_code_name' => 'TTC - Las Breas Airport',
            ],
            [
                'iata_code' => 'ZAL',
                'name' => 'Pichoy Airport',
                'iata_code_name' => 'ZAL - Pichoy Airport',
            ],
            [
                'iata_code' => 'KNA',
                'name' => 'Vi帽a del Mar Airport',
                'iata_code_name' => 'KNA - Vi帽a del Mar Airport',
            ],
            [
                'iata_code' => 'ATF',
                'name' => 'Chacho谩n Regional Airport',
                'iata_code_name' => 'ATF - Chacho谩n Regional Airport',
            ],
            [
                'iata_code' => 'OCC',
                'name' => 'Francisco De Orellana Airport',
                'iata_code_name' => 'OCC - Francisco De Orellana Airport',
            ],
            [
                'iata_code' => 'CUE',
                'name' => 'Mariscal Lamar Airport',
                'iata_code_name' => 'CUE - Mariscal Lamar Airport',
            ],
            [
                'iata_code' => 'GYE',
                'name' => 'Jos茅 Joaqu铆n de Olmedo International Airport',
                'iata_code_name' => 'GYE - Jos茅 Joaqu铆n de Olmedo International Airport',
            ],
            [
                'iata_code' => 'TNW',
                'name' => 'Jumandy Airport',
                'iata_code_name' => 'TNW - Jumandy Airport',
            ],
            [
                'iata_code' => 'LTX',
                'name' => 'Cotopaxi International Airport',
                'iata_code_name' => 'LTX - Cotopaxi International Airport',
            ],
            [
                'iata_code' => 'MRR',
                'name' => 'Jose Maria Velasco Ibarra Airport',
                'iata_code_name' => 'MRR - Jose Maria Velasco Ibarra Airport',
            ],
            [
                'iata_code' => 'XMS',
                'name' => 'Coronel E Carvajal Airport',
                'iata_code_name' => 'XMS - Coronel E Carvajal Airport',
            ],
            [
                'iata_code' => 'MEC',
                'name' => 'Eloy Alfaro International Airport',
                'iata_code_name' => 'MEC - Eloy Alfaro International Airport',
            ],
            [
                'iata_code' => 'PVO',
                'name' => 'Reales Tamarindos Airport',
                'iata_code_name' => 'PVO - Reales Tamarindos Airport',
            ],
            [
                'iata_code' => 'UIO',
                'name' => 'Mariscal Sucre International Airport',
                'iata_code_name' => 'UIO - Mariscal Sucre International Airport',
            ],
            [
                'iata_code' => 'ETR',
                'name' => 'Santa Rosa - Artillery Colonel Victor Larrea International Airport',
                'iata_code_name' => 'ETR - Santa Rosa - Artillery Colonel Victor Larrea International Airport',
            ],
            [
                'iata_code' => 'SNC',
                'name' => 'General Ulpiano Paez Airport',
                'iata_code_name' => 'SNC - General Ulpiano Paez Airport',
            ],
            [
                'iata_code' => 'ESM',
                'name' => 'Carlos Concha Torres International Airport',
                'iata_code_name' => 'ESM - Carlos Concha Torres International Airport',
            ],
            [
                'iata_code' => 'TPC',
                'name' => 'Tarapoa Airport',
                'iata_code_name' => 'TPC - Tarapoa Airport',
            ],
            [
                'iata_code' => 'TUA',
                'name' => 'Lieutenant Colonel Luis A. Mantilla International Airport',
                'iata_code_name' => 'TUA - Lieutenant Colonel Luis A. Mantilla International Airport',
            ],
            [
                'iata_code' => 'PSY',
                'name' => 'Port Stanley Airport',
                'iata_code_name' => 'PSY - Port Stanley Airport',
            ],
            [
                'iata_code' => 'ASU',
                'name' => 'Aeropuerto Internacional Silvio Pettirossi',
                'iata_code_name' => 'ASU - Aeropuerto Internacional Silvio Pettirossi',
            ],
            [
                'iata_code' => 'AYO',
                'name' => 'Aeropuerto Nacional Juan de Ayolas',
                'iata_code_name' => 'AYO - Aeropuerto Nacional Juan de Ayolas',
            ],
            [
                'iata_code' => 'CIO',
                'name' => 'Aeropuerto Nacional Tte. Cnel. Carmelo Peralta',
                'iata_code_name' => 'CIO - Aeropuerto Nacional Tte. Cnel. Carmelo Peralta',
            ],
            [
                'iata_code' => 'ENO',
                'name' => 'Aeropuerto Internacional Tte. Am铆n Ayub Gonz谩lez',
                'iata_code_name' => 'ENO - Aeropuerto Internacional Tte. Am铆n Ayub Gonz谩lez',
            ],
            [
                'iata_code' => 'AGT',
                'name' => 'Aeropuerto Internacional Guaran铆',
                'iata_code_name' => 'AGT - Aeropuerto Internacional Guaran铆',
            ],
            [
                'iata_code' => 'ESG',
                'name' => 'Aeropuerto Internacional Dr. Luis Maria Arga帽a',
                'iata_code_name' => 'ESG - Aeropuerto Internacional Dr. Luis Maria Arga帽a',
            ],
            [
                'iata_code' => 'PIL',
                'name' => 'Aer贸dromo Don Carlos Miguel Gimenez',
                'iata_code_name' => 'PIL - Aer贸dromo Don Carlos Miguel Gimenez',
            ],
            [
                'iata_code' => 'PJC',
                'name' => 'Aeropuerto Nacional Dr. Augusto Roberto Fuster',
                'iata_code_name' => 'PJC - Aeropuerto Nacional Dr. Augusto Roberto Fuster',
            ],
            [
                'iata_code' => 'API',
                'name' => 'Gomez Nino Apiay Air Base',
                'iata_code_name' => 'API - Gomez Nino Apiay Air Base',
            ],
            [
                'iata_code' => 'AXM',
                'name' => 'El Eden Airport',
                'iata_code_name' => 'AXM - El Eden Airport',
            ],
            [
                'iata_code' => 'PUU',
                'name' => 'Tres De Mayo Airport',
                'iata_code_name' => 'PUU - Tres De Mayo Airport',
            ],
            [
                'iata_code' => 'ELB',
                'name' => 'Las Flores Airport',
                'iata_code_name' => 'ELB - Las Flores Airport',
            ],
            [
                'iata_code' => 'BGA',
                'name' => 'Palonegro Airport',
                'iata_code_name' => 'BGA - Palonegro Airport',
            ],
            [
                'iata_code' => 'BOG',
                'name' => 'El Dorado International Airport',
                'iata_code_name' => 'BOG - El Dorado International Airport',
            ],
            [
                'iata_code' => 'BAQ',
                'name' => 'Ernesto Cortissoz International Airport',
                'iata_code_name' => 'BAQ - Ernesto Cortissoz International Airport',
            ],
            [
                'iata_code' => 'BSC',
                'name' => 'Jos茅 Celestino Mutis Airport',
                'iata_code_name' => 'BSC - Jos茅 Celestino Mutis Airport',
            ],
            [
                'iata_code' => 'BUN',
                'name' => 'Gerardo Tobar L贸pez Airport',
                'iata_code_name' => 'BUN - Gerardo Tobar L贸pez Airport',
            ],
            [
                'iata_code' => 'CUC',
                'name' => 'Camilo Daza International Airport',
                'iata_code_name' => 'CUC - Camilo Daza International Airport',
            ],
            [
                'iata_code' => 'CTG',
                'name' => 'Rafael Nu帽ez International Airport',
                'iata_code_name' => 'CTG - Rafael Nu帽ez International Airport',
            ],
            [
                'iata_code' => 'CLO',
                'name' => 'Alfonso Bonilla Aragon International Airport',
                'iata_code_name' => 'CLO - Alfonso Bonilla Aragon International Airport',
            ],
            [
                'iata_code' => 'TCO',
                'name' => 'La Florida Airport',
                'iata_code_name' => 'TCO - La Florida Airport',
            ],
            [
                'iata_code' => 'CAQ',
                'name' => 'Juan H White Airport',
                'iata_code_name' => 'CAQ - Juan H White Airport',
            ],
            [
                'iata_code' => 'CVE',
                'name' => 'Cove帽as Airport',
                'iata_code_name' => 'CVE - Cove帽as Airport',
            ],
            [
                'iata_code' => 'CZU',
                'name' => 'Las Brujas Airport',
                'iata_code_name' => 'CZU - Las Brujas Airport',
            ],
            [
                'iata_code' => 'EBG',
                'name' => 'El Bagre Airport',
                'iata_code_name' => 'EBG - El Bagre Airport',
            ],
            [
                'iata_code' => 'EJA',
                'name' => 'Yarigu铆es Airport',
                'iata_code_name' => 'EJA - Yarigu铆es Airport',
            ],
            [
                'iata_code' => 'FLA',
                'name' => 'Gustavo Artunduaga Paredes Airport',
                'iata_code_name' => 'FLA - Gustavo Artunduaga Paredes Airport',
            ],
            [
                'iata_code' => 'GIR',
                'name' => 'Santiago Vila Airport',
                'iata_code_name' => 'GIR - Santiago Vila Airport',
            ],
            [
                'iata_code' => 'CRC',
                'name' => 'Santa Ana Airport',
                'iata_code_name' => 'CRC - Santa Ana Airport',
            ],
            [
                'iata_code' => 'GPI',
                'name' => 'Juan Casiano Airport',
                'iata_code_name' => 'GPI - Juan Casiano Airport',
            ],
            [
                'iata_code' => 'IBE',
                'name' => 'Perales Airport',
                'iata_code_name' => 'IBE - Perales Airport',
            ],
            [
                'iata_code' => 'IPI',
                'name' => 'San Luis Airport',
                'iata_code_name' => 'IPI - San Luis Airport',
            ],
            [
                'iata_code' => 'APO',
                'name' => 'Antonio Rold谩n Betancur Airport',
                'iata_code_name' => 'APO - Antonio Rold谩n Betancur Airport',
            ],
            [
                'iata_code' => 'MCJ',
                'name' => 'Jorge Isaac Airport',
                'iata_code_name' => 'MCJ - Jorge Isaac Airport',
            ],
            [
                'iata_code' => 'LET',
                'name' => 'Alfredo V谩squez Cobo International Airport',
                'iata_code_name' => 'LET - Alfredo V谩squez Cobo International Airport',
            ],
            [
                'iata_code' => 'EOH',
                'name' => 'Enrique Olaya Herrera Airport',
                'iata_code_name' => 'EOH - Enrique Olaya Herrera Airport',
            ],
            [
                'iata_code' => 'MGN',
                'name' => 'Baracoa Airport',
                'iata_code_name' => 'MGN - Baracoa Airport',
            ],
            [
                'iata_code' => 'MTR',
                'name' => 'Los Garzones Airport',
                'iata_code_name' => 'MTR - Los Garzones Airport',
            ],
            [
                'iata_code' => 'MVP',
                'name' => 'Fabio Alberto Leon Bentley Airport',
                'iata_code_name' => 'MVP - Fabio Alberto Leon Bentley Airport',
            ],
            [
                'iata_code' => 'MZL',
                'name' => 'La Nubia Airport',
                'iata_code_name' => 'MZL - La Nubia Airport',
            ],
            [
                'iata_code' => 'NVA',
                'name' => 'Benito Salas Airport',
                'iata_code_name' => 'NVA - Benito Salas Airport',
            ],
            [
                'iata_code' => 'OCV',
                'name' => 'Aguas Claras Airport',
                'iata_code_name' => 'OCV - Aguas Claras Airport',
            ],
            [
                'iata_code' => 'PCR',
                'name' => 'German Olano Airport',
                'iata_code_name' => 'PCR - German Olano Airport',
            ],
            [
                'iata_code' => 'PDA',
                'name' => 'Obando Cesar Gaviria Trujillo Airport',
                'iata_code_name' => 'PDA - Obando Cesar Gaviria Trujillo Airport',
            ],
            [
                'iata_code' => 'PEI',
                'name' => 'Mateca帽a International Airport',
                'iata_code_name' => 'PEI - Mateca帽a International Airport',
            ],
            [
                'iata_code' => 'PTX',
                'name' => 'Pitalito Airport',
                'iata_code_name' => 'PTX - Pitalito Airport',
            ],
            [
                'iata_code' => 'PPN',
                'name' => 'Guillermo Le贸n Valencia Airport',
                'iata_code_name' => 'PPN - Guillermo Le贸n Valencia Airport',
            ],
            [
                'iata_code' => 'PAL',
                'name' => 'German Olano Air Base',
                'iata_code_name' => 'PAL - German Olano Air Base',
            ],
            [
                'iata_code' => 'PSO',
                'name' => 'Antonio Nari帽o Airport',
                'iata_code_name' => 'PSO - Antonio Nari帽o Airport',
            ],
            [
                'iata_code' => 'PVA',
                'name' => 'El Embrujo Airport',
                'iata_code_name' => 'PVA - El Embrujo Airport',
            ],
            [
                'iata_code' => 'PZA',
                'name' => 'Paz De Ariporo Airport',
                'iata_code_name' => 'PZA - Paz De Ariporo Airport',
            ],
            [
                'iata_code' => 'MQU',
                'name' => 'Mariquita Airport',
                'iata_code_name' => 'MQU - Mariquita Airport',
            ],
            [
                'iata_code' => 'MDE',
                'name' => 'Jose Maria C贸rdova International Airport',
                'iata_code_name' => 'MDE - Jose Maria C贸rdova International Airport',
            ],
            [
                'iata_code' => 'RCH',
                'name' => 'Almirante Padilla Airport',
                'iata_code_name' => 'RCH - Almirante Padilla Airport',
            ],
            [
                'iata_code' => 'SJE',
                'name' => 'Jorge E. Gonzalez Torres Airport',
                'iata_code_name' => 'SJE - Jorge E. Gonzalez Torres Airport',
            ],
            [
                'iata_code' => 'SMR',
                'name' => 'Sim贸n Bol铆var International Airport',
                'iata_code_name' => 'SMR - Sim贸n Bol铆var International Airport',
            ],
            [
                'iata_code' => 'ADZ',
                'name' => 'Gustavo Rojas Pinilla International Airport',
                'iata_code_name' => 'ADZ - Gustavo Rojas Pinilla International Airport',
            ],
            [
                'iata_code' => 'SVI',
                'name' => 'Eduardo Falla Solano Airport',
                'iata_code_name' => 'SVI - Eduardo Falla Solano Airport',
            ],
            [
                'iata_code' => 'TME',
                'name' => 'Gustavo Vargas Airport',
                'iata_code_name' => 'TME - Gustavo Vargas Airport',
            ],
            [
                'iata_code' => 'TQS',
                'name' => 'Captain Ernesto Esguerra Cubides Air Base',
                'iata_code_name' => 'TQS - Captain Ernesto Esguerra Cubides Air Base',
            ],
            [
                'iata_code' => 'AUC',
                'name' => 'Santiago Perez Airport',
                'iata_code_name' => 'AUC - Santiago Perez Airport',
            ],
            [
                'iata_code' => 'UIB',
                'name' => 'El Cara帽o Airport',
                'iata_code_name' => 'UIB - El Cara帽o Airport',
            ],
            [
                'iata_code' => 'ULQ',
                'name' => 'Heriberto G铆l Mart铆nez Airport',
                'iata_code_name' => 'ULQ - Heriberto G铆l Mart铆nez Airport',
            ],
            [
                'iata_code' => 'VUP',
                'name' => 'Alfonso L贸pez Pumarejo Airport',
                'iata_code_name' => 'VUP - Alfonso L贸pez Pumarejo Airport',
            ],
            [
                'iata_code' => 'VVC',
                'name' => 'Vanguardia Airport',
                'iata_code_name' => 'VVC - Vanguardia Airport',
            ],
            [
                'iata_code' => 'EYP',
                'name' => 'El Alcaravan - Yopal Airport',
                'iata_code_name' => 'EYP - El Alcaravan - Yopal Airport',
            ],
            [
                'iata_code' => 'SRE',
                'name' => 'Alcantar铆 Airport',
                'iata_code_name' => 'SRE - Alcantar铆 Airport',
            ],
            [
                'iata_code' => 'BJO',
                'name' => 'Bermejo Airport',
                'iata_code_name' => 'BJO - Bermejo Airport',
            ],
            [
                'iata_code' => 'CBB',
                'name' => 'Jorge Wilsterman International Airport',
                'iata_code_name' => 'CBB - Jorge Wilsterman International Airport',
            ],
            [
                'iata_code' => 'CIJ',
                'name' => 'Capit谩n An铆bal Arab Airport',
                'iata_code_name' => 'CIJ - Capit谩n An铆bal Arab Airport',
            ],
            [
                'iata_code' => 'SRZ',
                'name' => 'El Trompillo Airport',
                'iata_code_name' => 'SRZ - El Trompillo Airport',
            ],
            [
                'iata_code' => 'GYA',
                'name' => 'Guayaramer铆n Airport',
                'iata_code_name' => 'GYA - Guayaramer铆n Airport',
            ],
            [
                'iata_code' => 'LPB',
                'name' => 'El Alto International Airport',
                'iata_code_name' => 'LPB - El Alto International Airport',
            ],
            [
                'iata_code' => 'ORU',
                'name' => 'Juan Mendoza Airport',
                'iata_code_name' => 'ORU - Juan Mendoza Airport',
            ],
            [
                'iata_code' => 'POI',
                'name' => 'Capitan Nicolas Rojas Airport',
                'iata_code_name' => 'POI - Capitan Nicolas Rojas Airport',
            ],
            [
                'iata_code' => 'PSZ',
                'name' => 'Capit谩n Av. Salvador Ogaya G. airport',
                'iata_code_name' => 'PSZ - Capit谩n Av. Salvador Ogaya G. airport',
            ],
            [
                'iata_code' => 'RIB',
                'name' => 'Capit谩n Av. Selin Zeitun Lopez Airport',
                'iata_code_name' => 'RIB - Capit谩n Av. Selin Zeitun Lopez Airport',
            ],
            [
                'iata_code' => 'SBL',
                'name' => 'Santa Ana Del Yacuma Airport',
                'iata_code_name' => 'SBL - Santa Ana Del Yacuma Airport',
            ],
            [
                'iata_code' => 'TJA',
                'name' => 'Capitan Oriel Lea Plaza Airport',
                'iata_code_name' => 'TJA - Capitan Oriel Lea Plaza Airport',
            ],
            [
                'iata_code' => 'TDD',
                'name' => 'Teniente Av. Jorge Henrich Arauz Airport',
                'iata_code_name' => 'TDD - Teniente Av. Jorge Henrich Arauz Airport',
            ],
            [
                'iata_code' => 'VLM',
                'name' => 'Teniente Coronel Rafael Pab贸n Airport',
                'iata_code_name' => 'VLM - Teniente Coronel Rafael Pab贸n Airport',
            ],
            [
                'iata_code' => 'VVI',
                'name' => 'Viru Viru International Airport',
                'iata_code_name' => 'VVI - Viru Viru International Airport',
            ],
            [
                'iata_code' => 'BYC',
                'name' => 'Yacuiba Airport',
                'iata_code_name' => 'BYC - Yacuiba Airport',
            ],
            [
                'iata_code' => 'PBM',
                'name' => 'Johan Adolf Pengel International Airport',
                'iata_code_name' => 'PBM - Johan Adolf Pengel International Airport',
            ],
            [
                'iata_code' => 'JSO',
                'name' => 'Dr. Luciano de Arruda Coelho Regional Airport',
                'iata_code_name' => 'JSO - Dr. Luciano de Arruda Coelho Regional Airport',
            ],
            [
                'iata_code' => 'EEA',
                'name' => 'Planalto Serrano Regional Airport',
                'iata_code_name' => 'EEA - Planalto Serrano Regional Airport',
            ],
            [
                'iata_code' => 'LHN',
                'name' => 'Linhares Municipal Airport',
                'iata_code_name' => 'LHN - Linhares Municipal Airport',
            ],
            [
                'iata_code' => 'CAY',
                'name' => 'Cayenne 鈥?F茅lix Ebou茅 Airport',
                'iata_code_name' => 'CAY - Cayenne 鈥?F茅lix Ebou茅 Airport',
            ],
            [
                'iata_code' => 'OYP',
                'name' => 'Saint-Georges-de-l\'Oyapock Airport',
                'iata_code_name' => 'OYP - Saint-Georges-de-l\'Oyapock Airport',
            ],
            [
                'iata_code' => 'AYX',
                'name' => 'Teniente General Gerardo P茅rez Pinedo Airport',
                'iata_code_name' => 'AYX - Teniente General Gerardo P茅rez Pinedo Airport',
            ],
            [
                'iata_code' => 'IBP',
                'name' => 'Iberia Airport',
                'iata_code_name' => 'IBP - Iberia Airport',
            ],
            [
                'iata_code' => 'PCL',
                'name' => 'Cap FAP David Abenzur Rengifo International Airport',
                'iata_code_name' => 'PCL - Cap FAP David Abenzur Rengifo International Airport',
            ],
            [
                'iata_code' => 'CHM',
                'name' => 'FAP Lieutenant Jaime Andres de Montreuil Morales Airport',
                'iata_code_name' => 'CHM - FAP Lieutenant Jaime Andres de Montreuil Morales Airport',
            ],
            [
                'iata_code' => 'CIX',
                'name' => 'Air Force Captain Jose A Quinones Gonzales International Airport',
                'iata_code_name' => 'CIX - Air Force Captain Jose A Quinones Gonzales International Airport',
            ],
            [
                'iata_code' => 'AYP',
                'name' => 'Air Force Colonel Alfredo Mendivil Duarte Airport',
                'iata_code_name' => 'AYP - Air Force Colonel Alfredo Mendivil Duarte Airport',
            ],
            [
                'iata_code' => 'ATA',
                'name' => 'Comandante FAP German Arias Graziani Airport',
                'iata_code_name' => 'ATA - Comandante FAP German Arias Graziani Airport',
            ],
            [
                'iata_code' => 'LIM',
                'name' => 'Jorge Ch谩vez International Airport',
                'iata_code_name' => 'LIM - Jorge Ch谩vez International Airport',
            ],
            [
                'iata_code' => 'RIJ',
                'name' => 'Juan Simons Vela Airport',
                'iata_code_name' => 'RIJ - Juan Simons Vela Airport',
            ],
            [
                'iata_code' => 'JAE',
                'name' => 'Shumba Airport',
                'iata_code_name' => 'JAE - Shumba Airport',
            ],
            [
                'iata_code' => 'JJI',
                'name' => 'Juanjui Airport',
                'iata_code_name' => 'JJI - Juanjui Airport',
            ],
            [
                'iata_code' => 'JAU',
                'name' => 'Francisco Carle Airport',
                'iata_code_name' => 'JAU - Francisco Carle Airport',
            ],
            [
                'iata_code' => 'JUL',
                'name' => 'Inca Manco Capac International Airport',
                'iata_code_name' => 'JUL - Inca Manco Capac International Airport',
            ],
            [
                'iata_code' => 'CJA',
                'name' => 'Mayor General FAP Armando Revoredo Iglesias Airport',
                'iata_code_name' => 'CJA - Mayor General FAP Armando Revoredo Iglesias Airport',
            ],
            [
                'iata_code' => 'ILQ',
                'name' => 'General Jorge Fernandez Maldon Airport',
                'iata_code_name' => 'ILQ - General Jorge Fernandez Maldon Airport',
            ],
            [
                'iata_code' => 'TBP',
                'name' => 'Captain Pedro Canga Rodr铆guez International Airport',
                'iata_code_name' => 'TBP - Captain Pedro Canga Rodr铆guez International Airport',
            ],
            [
                'iata_code' => 'YMS',
                'name' => 'Moises Benzaquen Rengifo Airport',
                'iata_code_name' => 'YMS - Moises Benzaquen Rengifo Airport',
            ],
            [
                'iata_code' => 'HUU',
                'name' => 'Alferez Fap David Figueroa Fernandini Airport',
                'iata_code_name' => 'HUU - Alferez Fap David Figueroa Fernandini Airport',
            ],
            [
                'iata_code' => 'CHH',
                'name' => 'Chachapoyas Airport',
                'iata_code_name' => 'CHH - Chachapoyas Airport',
            ],
            [
                'iata_code' => 'IQT',
                'name' => 'Coronel FAP Francisco Secada Vignetta International Airport',
                'iata_code_name' => 'IQT - Coronel FAP Francisco Secada Vignetta International Airport',
            ],
            [
                'iata_code' => 'AQP',
                'name' => 'Rodr铆guez Ball贸n International Airport',
                'iata_code_name' => 'AQP - Rodr铆guez Ball贸n International Airport',
            ],
            [
                'iata_code' => 'TRU',
                'name' => 'Capitan FAP Carlos Martinez De Pinillos International Airport',
                'iata_code_name' => 'TRU - Capitan FAP Carlos Martinez De Pinillos International Airport',
            ],
            [
                'iata_code' => 'PIO',
                'name' => 'Captain Ren谩n El铆as Olivera International Airport',
                'iata_code_name' => 'PIO - Captain Ren谩n El铆as Olivera International Airport',
            ],
            [
                'iata_code' => 'TPP',
                'name' => 'Cadete FAP Guillermo Del Castillo Paredes Airport',
                'iata_code_name' => 'TPP - Cadete FAP Guillermo Del Castillo Paredes Airport',
            ],
            [
                'iata_code' => 'TCQ',
                'name' => 'Coronel FAP Carlos Ciriani Santa Rosa International Airport',
                'iata_code_name' => 'TCQ - Coronel FAP Carlos Ciriani Santa Rosa International Airport',
            ],
            [
                'iata_code' => 'PEM',
                'name' => 'Padre Aldamiz International Airport',
                'iata_code_name' => 'PEM - Padre Aldamiz International Airport',
            ],
            [
                'iata_code' => 'PIU',
                'name' => 'Capit谩n FAP Guillermo Concha Iberico International Airport',
                'iata_code_name' => 'PIU - Capit谩n FAP Guillermo Concha Iberico International Airport',
            ],
            [
                'iata_code' => 'TYL',
                'name' => 'Captain Victor Montes Arias International Airport',
                'iata_code_name' => 'TYL - Captain Victor Montes Arias International Airport',
            ],
            [
                'iata_code' => 'NZC',
                'name' => 'Maria Reiche Neuman Airport',
                'iata_code_name' => 'NZC - Maria Reiche Neuman Airport',
            ],
            [
                'iata_code' => 'CUZ',
                'name' => 'Alejandro Velasco Astete International Airport',
                'iata_code_name' => 'CUZ - Alejandro Velasco Astete International Airport',
            ],
            [
                'iata_code' => 'DZO',
                'name' => 'Santa Bernardina International Airport',
                'iata_code_name' => 'DZO - Santa Bernardina International Airport',
            ],
            [
                'iata_code' => 'PDP',
                'name' => 'Capitan Corbeta CA Curbelo International Airport',
                'iata_code_name' => 'PDP - Capitan Corbeta CA Curbelo International Airport',
            ],
            [
                'iata_code' => 'MVD',
                'name' => 'Carrasco General Ces谩reo L. Berisso International Airport',
                'iata_code_name' => 'MVD - Carrasco General Ces谩reo L. Berisso International Airport',
            ],
            [
                'iata_code' => 'PDU',
                'name' => 'Tydeo Larre Borges Airport',
                'iata_code_name' => 'PDU - Tydeo Larre Borges Airport',
            ],
            [
                'iata_code' => 'STY',
                'name' => 'Nueva Hesperides International Airport',
                'iata_code_name' => 'STY - Nueva Hesperides International Airport',
            ],
            [
                'iata_code' => 'AGV',
                'name' => 'Oswaldo Guevara Mujica Airport',
                'iata_code_name' => 'AGV - Oswaldo Guevara Mujica Airport',
            ],
            [
                'iata_code' => 'AAO',
                'name' => 'Anaco Airport',
                'iata_code_name' => 'AAO - Anaco Airport',
            ],
            [
                'iata_code' => 'BLA',
                'name' => 'General Jos茅 Antonio Anzoategui International Airport',
                'iata_code_name' => 'BLA - General Jos茅 Antonio Anzoategui International Airport',
            ],
            [
                'iata_code' => 'BNS',
                'name' => 'Barinas Airport',
                'iata_code_name' => 'BNS - Barinas Airport',
            ],
            [
                'iata_code' => 'BRM',
                'name' => 'Barquisimeto International Airport',
                'iata_code_name' => 'BRM - Barquisimeto International Airport',
            ],
            [
                'iata_code' => 'MYC',
                'name' => 'Escuela Mariscal Sucre Airport',
                'iata_code_name' => 'MYC - Escuela Mariscal Sucre Airport',
            ],
            [
                'iata_code' => 'CBL',
                'name' => 'General Tomas de Heres Airport',
                'iata_code_name' => 'CBL - General Tomas de Heres Airport',
            ],
            [
                'iata_code' => 'CXA',
                'name' => 'Caicara del Orinoco Airport',
                'iata_code_name' => 'CXA - Caicara del Orinoco Airport',
            ],
            [
                'iata_code' => 'CLZ',
                'name' => 'Calabozo Airport',
                'iata_code_name' => 'CLZ - Calabozo Airport',
            ],
            [
                'iata_code' => 'CAJ',
                'name' => 'Canaima Airport',
                'iata_code_name' => 'CAJ - Canaima Airport',
            ],
            [
                'iata_code' => 'CUP',
                'name' => 'General Francisco Berm煤dez Airport',
                'iata_code_name' => 'CUP - General Francisco Berm煤dez Airport',
            ],
            [
                'iata_code' => 'CZE',
                'name' => 'Jos茅 Leonardo Chirinos Airport',
                'iata_code_name' => 'CZE - Jos茅 Leonardo Chirinos Airport',
            ],
            [
                'iata_code' => 'CUM',
                'name' => 'Cuman谩 (Antonio Jos茅 de Sucre) Airport',
                'iata_code_name' => 'CUM - Cuman谩 (Antonio Jos茅 de Sucre) Airport',
            ],
            [
                'iata_code' => 'EOR',
                'name' => 'El Dorado Airport',
                'iata_code_name' => 'EOR - El Dorado Airport',
            ],
            [
                'iata_code' => 'EOZ',
                'name' => 'Elorza Airport',
                'iata_code_name' => 'EOZ - Elorza Airport',
            ],
            [
                'iata_code' => 'GDO',
                'name' => 'Guasdualito Airport',
                'iata_code_name' => 'GDO - Guasdualito Airport',
            ],
            [
                'iata_code' => 'GUI',
                'name' => 'Guiria Airport',
                'iata_code_name' => 'GUI - Guiria Airport',
            ],
            [
                'iata_code' => 'GUQ',
                'name' => 'Guanare Airport',
                'iata_code_name' => 'GUQ - Guanare Airport',
            ],
            [
                'iata_code' => 'LSP',
                'name' => 'Josefa Camejo International Airport',
                'iata_code_name' => 'LSP - Josefa Camejo International Airport',
            ],
            [
                'iata_code' => 'LFR',
                'name' => 'La Fria Airport',
                'iata_code_name' => 'LFR - La Fria Airport',
            ],
            [
                'iata_code' => 'MAR',
                'name' => 'La Chinita International Airport',
                'iata_code_name' => 'MAR - La Chinita International Airport',
            ],
            [
                'iata_code' => 'MRD',
                'name' => 'Alberto Carnevalli Airport',
                'iata_code_name' => 'MRD - Alberto Carnevalli Airport',
            ],
            [
                'iata_code' => 'PMV',
                'name' => 'Del Caribe Santiago Mari帽o International Airport',
                'iata_code_name' => 'PMV - Del Caribe Santiago Mari帽o International Airport',
            ],
            [
                'iata_code' => 'CCS',
                'name' => 'Maiquet铆a Sim贸n Bol铆var International Airport',
                'iata_code_name' => 'CCS - Maiquet铆a Sim贸n Bol铆var International Airport',
            ],
            [
                'iata_code' => 'MUN',
                'name' => 'Jos茅 Tadeo Monagas International Airport',
                'iata_code_name' => 'MUN - Jos茅 Tadeo Monagas International Airport',
            ],
            [
                'iata_code' => 'PYH',
                'name' => 'Cacique Aramare Airport',
                'iata_code_name' => 'PYH - Cacique Aramare Airport',
            ],
            [
                'iata_code' => 'PBL',
                'name' => 'General Bartolome Salom International Airport',
                'iata_code_name' => 'PBL - General Bartolome Salom International Airport',
            ],
            [
                'iata_code' => 'SCI',
                'name' => 'Paramillo Airport',
                'iata_code_name' => 'SCI - Paramillo Airport',
            ],
            [
                'iata_code' => 'PZO',
                'name' => 'General Manuel Carlos Piar International Airport',
                'iata_code_name' => 'PZO - General Manuel Carlos Piar International Airport',
            ],
            [
                'iata_code' => 'PTM',
                'name' => 'Palmarito Airport',
                'iata_code_name' => 'PTM - Palmarito Airport',
            ],
            [
                'iata_code' => 'SVZ',
                'name' => 'San Antonio Del Tachira Airport',
                'iata_code_name' => 'SVZ - San Antonio Del Tachira Airport',
            ],
            [
                'iata_code' => 'SNV',
                'name' => 'Santa Elena de Uairen Airport',
                'iata_code_name' => 'SNV - Santa Elena de Uairen Airport',
            ],
            [
                'iata_code' => 'STD',
                'name' => 'Mayor Buenaventura Vivas International Airport',
                'iata_code_name' => 'STD - Mayor Buenaventura Vivas International Airport',
            ],
            [
                'iata_code' => 'SNF',
                'name' => 'Sub Teniente Nestor Arias Airport',
                'iata_code_name' => 'SNF - Sub Teniente Nestor Arias Airport',
            ],
            [
                'iata_code' => 'SFD',
                'name' => 'San Fernando de Apure Las Flecheras National Airport',
                'iata_code_name' => 'SFD - San Fernando de Apure Las Flecheras National Airport',
            ],
            [
                'iata_code' => 'SOM',
                'name' => 'San Tom茅 Airport',
                'iata_code_name' => 'SOM - San Tom茅 Airport',
            ],
            [
                'iata_code' => 'STB',
                'name' => 'Miguel Urdaneta Fern谩ndez Airport',
                'iata_code_name' => 'STB - Miguel Urdaneta Fern谩ndez Airport',
            ],
            [
                'iata_code' => 'TUV',
                'name' => 'Tucupita Airport',
                'iata_code_name' => 'TUV - Tucupita Airport',
            ],
            [
                'iata_code' => 'TMO',
                'name' => 'Tumeremo Airport',
                'iata_code_name' => 'TMO - Tumeremo Airport',
            ],
            [
                'iata_code' => 'VLN',
                'name' => 'Arturo Michelena International Airport',
                'iata_code_name' => 'VLN - Arturo Michelena International Airport',
            ],
            [
                'iata_code' => 'VIG',
                'name' => 'Juan Pablo P茅rez Alfonso Airport',
                'iata_code_name' => 'VIG - Juan Pablo P茅rez Alfonso Airport',
            ],
            [
                'iata_code' => 'VLV',
                'name' => 'Dr. Antonio Nicol谩s Brice帽o Airport',
                'iata_code_name' => 'VLV - Dr. Antonio Nicol谩s Brice帽o Airport',
            ],
            [
                'iata_code' => 'VDP',
                'name' => 'Valle de La Pascua Airport',
                'iata_code_name' => 'VDP - Valle de La Pascua Airport',
            ],
            [
                'iata_code' => 'AUX',
                'name' => 'Aragua铆na Airport',
                'iata_code_name' => 'AUX - Aragua铆na Airport',
            ],
            [
                'iata_code' => 'GEO',
                'name' => 'Cheddi Jagan International Airport',
                'iata_code_name' => 'GEO - Cheddi Jagan International Airport',
            ],
            [
                'iata_code' => 'OGL',
                'name' => 'Eugene F. Correia International Airport',
                'iata_code_name' => 'OGL - Eugene F. Correia International Airport',
            ],
            [
                'iata_code' => 'KAI',
                'name' => 'Kaieteur International Airport',
                'iata_code_name' => 'KAI - Kaieteur International Airport',
            ],
            [
                'iata_code' => 'LTM',
                'name' => 'Lethem Airport',
                'iata_code_name' => 'LTM - Lethem Airport',
            ],
            [
                'iata_code' => 'ANU',
                'name' => 'V C Bird International Airport',
                'iata_code_name' => 'ANU - V C Bird International Airport',
            ],
            [
                'iata_code' => 'BBQ',
                'name' => 'Codrington Airport',
                'iata_code_name' => 'BBQ - Codrington Airport',
            ],
            [
                'iata_code' => 'BGI',
                'name' => 'Grantley Adams International Airport',
                'iata_code_name' => 'BGI - Grantley Adams International Airport',
            ],
            [
                'iata_code' => 'DCF',
                'name' => 'Canefield Airport',
                'iata_code_name' => 'DCF - Canefield Airport',
            ],
            [
                'iata_code' => 'DOM',
                'name' => 'Douglas-Charles Airport',
                'iata_code_name' => 'DOM - Douglas-Charles Airport',
            ],
            [
                'iata_code' => 'FDF',
                'name' => 'Martinique Aim茅 C茅saire International Airport',
                'iata_code_name' => 'FDF - Martinique Aim茅 C茅saire International Airport',
            ],
            [
                'iata_code' => 'SFG',
                'name' => 'Grand Case-l\'Esp茅rance Airport',
                'iata_code_name' => 'SFG - Grand Case-l\'Esp茅rance Airport',
            ],
            [
                'iata_code' => 'SBH',
                'name' => 'Saint Barth茅lemy - Gustaf III Airport',
                'iata_code_name' => 'SBH - Saint Barth茅lemy - Gustaf III Airport',
            ],
            [
                'iata_code' => 'GBJ',
                'name' => 'Marie-Galante Airport',
                'iata_code_name' => 'GBJ - Marie-Galante Airport',
            ],
            [
                'iata_code' => 'PTP',
                'name' => 'Guadeloupe - Maryse Cond茅 International Airport',
                'iata_code_name' => 'PTP - Guadeloupe - Maryse Cond茅 International Airport',
            ],
            [
                'iata_code' => 'GND',
                'name' => 'Maurice Bishop International Airport',
                'iata_code_name' => 'GND - Maurice Bishop International Airport',
            ],
            [
                'iata_code' => 'STT',
                'name' => 'Cyril E. King Airport',
                'iata_code_name' => 'STT - Cyril E. King Airport',
            ],
            [
                'iata_code' => 'STX',
                'name' => 'Henry E Rohlsen Airport',
                'iata_code_name' => 'STX - Henry E Rohlsen Airport',
            ],
            [
                'iata_code' => 'ARE',
                'name' => 'Antonio Nery Juarbe Pol Airport',
                'iata_code_name' => 'ARE - Antonio Nery Juarbe Pol Airport',
            ],
            [
                'iata_code' => 'BQN',
                'name' => 'Rafael Hern谩ndez International Airport',
                'iata_code_name' => 'BQN - Rafael Hern谩ndez International Airport',
            ],
            [
                'iata_code' => 'CPX',
                'name' => 'Benjamin Rivera Noriega Airport',
                'iata_code_name' => 'CPX - Benjamin Rivera Noriega Airport',
            ],
            [
                'iata_code' => 'SIG',
                'name' => 'Fernando Luis Ribas Dominicci Airport',
                'iata_code_name' => 'SIG - Fernando Luis Ribas Dominicci Airport',
            ],
            [
                'iata_code' => 'MAZ',
                'name' => 'Eugenio Maria De Hostos Airport',
                'iata_code_name' => 'MAZ - Eugenio Maria De Hostos Airport',
            ],
            [
                'iata_code' => 'PSE',
                'name' => 'Mercedita Airport',
                'iata_code_name' => 'PSE - Mercedita Airport',
            ],
            [
                'iata_code' => 'NRR',
                'name' => 'Jos茅 Aponte de la Torre Airport',
                'iata_code_name' => 'NRR - Jos茅 Aponte de la Torre Airport',
            ],
            [
                'iata_code' => 'SJU',
                'name' => 'Luis Munoz Marin International Airport',
                'iata_code_name' => 'SJU - Luis Munoz Marin International Airport',
            ],
            [
                'iata_code' => 'VQS',
                'name' => 'Antonio Rivera Rodriguez Airport',
                'iata_code_name' => 'VQS - Antonio Rivera Rodriguez Airport',
            ],
            [
                'iata_code' => 'SKB',
                'name' => 'Robert L. Bradshaw International Airport',
                'iata_code_name' => 'SKB - Robert L. Bradshaw International Airport',
            ],
            [
                'iata_code' => 'NEV',
                'name' => 'Vance W. Amory International Airport',
                'iata_code_name' => 'NEV - Vance W. Amory International Airport',
            ],
            [
                'iata_code' => 'SLU',
                'name' => 'George F. L. Charles Airport',
                'iata_code_name' => 'SLU - George F. L. Charles Airport',
            ],
            [
                'iata_code' => 'UVF',
                'name' => 'Hewanorra International Airport',
                'iata_code_name' => 'UVF - Hewanorra International Airport',
            ],
            [
                'iata_code' => 'AUA',
                'name' => 'Queen Beatrix International Airport',
                'iata_code_name' => 'AUA - Queen Beatrix International Airport',
            ],
            [
                'iata_code' => 'BON',
                'name' => 'Flamingo International Airport',
                'iata_code_name' => 'BON - Flamingo International Airport',
            ],
            [
                'iata_code' => 'CUR',
                'name' => 'Hato International Airport',
                'iata_code_name' => 'CUR - Hato International Airport',
            ],
            [
                'iata_code' => 'EUX',
                'name' => 'F. D. Roosevelt Airport',
                'iata_code_name' => 'EUX - F. D. Roosevelt Airport',
            ],
            [
                'iata_code' => 'SXM',
                'name' => 'Princess Juliana International Airport',
                'iata_code_name' => 'SXM - Princess Juliana International Airport',
            ],
            [
                'iata_code' => 'SAB',
                'name' => 'Juancho E. Yrausquin Airport',
                'iata_code_name' => 'SAB - Juancho E. Yrausquin Airport',
            ],
            [
                'iata_code' => 'AXA',
                'name' => 'Clayton J Lloyd International Airport',
                'iata_code_name' => 'AXA - Clayton J Lloyd International Airport',
            ],
            [
                'iata_code' => 'MNI',
                'name' => 'John A. Osborne Airport',
                'iata_code_name' => 'MNI - John A. Osborne Airport',
            ],
            [
                'iata_code' => 'TAB',
                'name' => 'A.N.R. Robinson International Airport',
                'iata_code_name' => 'TAB - A.N.R. Robinson International Airport',
            ],
            [
                'iata_code' => 'POS',
                'name' => 'Piarco International Airport',
                'iata_code_name' => 'POS - Piarco International Airport',
            ],
            [
                'iata_code' => 'EIS',
                'name' => 'Terrance B. Lettsome International Airport',
                'iata_code_name' => 'EIS - Terrance B. Lettsome International Airport',
            ],
            [
                'iata_code' => 'SVD',
                'name' => 'Argyle International Airport',
                'iata_code_name' => 'SVD - Argyle International Airport',
            ],
            [
                'iata_code' => 'BQU',
                'name' => 'J F Mitchell Airport',
                'iata_code_name' => 'BQU - J F Mitchell Airport',
            ],
            [
                'iata_code' => 'CIW',
                'name' => 'Canouan Airport',
                'iata_code_name' => 'CIW - Canouan Airport',
            ],
            [
                'iata_code' => 'MQS',
                'name' => 'Mustique Airport',
                'iata_code_name' => 'MQS - Mustique Airport',
            ],
            [
                'iata_code' => 'UNI',
                'name' => 'Union Island International Airport',
                'iata_code_name' => 'UNI - Union Island International Airport',
            ],
            [
                'iata_code' => 'BDA',
                'name' => 'L.F. Wade International Airport',
                'iata_code_name' => 'BDA - L.F. Wade International Airport',
            ],
            [
                'iata_code' => 'ALA',
                'name' => 'Almaty International Airport',
                'iata_code_name' => 'ALA - Almaty International Airport',
            ],
            [
                'iata_code' => 'BXH',
                'name' => 'Balkhash Airport',
                'iata_code_name' => 'BXH - Balkhash Airport',
            ],
            [
                'iata_code' => 'TDK',
                'name' => 'Taldykorgan Airport',
                'iata_code_name' => 'TDK - Taldykorgan Airport',
            ],
            [
                'iata_code' => 'NQZ',
                'name' => 'Nursultan Nazarbayev International Airport',
                'iata_code_name' => 'NQZ - Nursultan Nazarbayev International Airport',
            ],
            [
                'iata_code' => 'KOV',
                'name' => 'Kokshetau Airport',
                'iata_code_name' => 'KOV - Kokshetau Airport',
            ],
            [
                'iata_code' => 'PPK',
                'name' => 'Petropavl Airport',
                'iata_code_name' => 'PPK - Petropavl Airport',
            ],
            [
                'iata_code' => 'DMB',
                'name' => 'Taraz Airport',
                'iata_code_name' => 'DMB - Taraz Airport',
            ],
            [
                'iata_code' => 'BSZ',
                'name' => 'Manas International Airport',
                'iata_code_name' => 'BSZ - Manas International Airport',
            ],
            [
                'iata_code' => 'OSS',
                'name' => 'Osh Airport',
                'iata_code_name' => 'OSS - Osh Airport',
            ],
            [
                'iata_code' => 'CIT',
                'name' => 'Shymkent Airport',
                'iata_code_name' => 'CIT - Shymkent Airport',
            ],
            [
                'iata_code' => 'HSA',
                'name' => 'Hazrat Sultan International Airport',
                'iata_code_name' => 'HSA - Hazrat Sultan International Airport',
            ],
            [
                'iata_code' => 'DZN',
                'name' => 'Zhezkazgan National Airport',
                'iata_code_name' => 'DZN - Zhezkazgan National Airport',
            ],
            [
                'iata_code' => 'KGF',
                'name' => 'Sary-Arka Airport',
                'iata_code_name' => 'KGF - Sary-Arka Airport',
            ],
            [
                'iata_code' => 'BXY',
                'name' => 'Baikonur Krayniy Airport',
                'iata_code_name' => 'BXY - Baikonur Krayniy Airport',
            ],
            [
                'iata_code' => 'URA',
                'name' => 'Uralsk Airport',
                'iata_code_name' => 'URA - Uralsk Airport',
            ],
            [
                'iata_code' => 'EKB',
                'name' => 'Ekibastuz Airport',
                'iata_code_name' => 'EKB - Ekibastuz Airport',
            ],
            [
                'iata_code' => 'UKK',
                'name' => 'Ust-Kamenogorsk Airport',
                'iata_code_name' => 'UKK - Ust-Kamenogorsk Airport',
            ],
            [
                'iata_code' => 'PWQ',
                'name' => 'Pavlodar Airport',
                'iata_code_name' => 'PWQ - Pavlodar Airport',
            ],
            [
                'iata_code' => 'PLX',
                'name' => 'Semey Airport',
                'iata_code_name' => 'PLX - Semey Airport',
            ],
            [
                'iata_code' => 'SCO',
                'name' => 'Aktau Airport',
                'iata_code_name' => 'SCO - Aktau Airport',
            ],
            [
                'iata_code' => 'GUW',
                'name' => 'Atyrau International Airport',
                'iata_code_name' => 'GUW - Atyrau International Airport',
            ],
            [
                'iata_code' => 'AKX',
                'name' => 'Aktobe Airport',
                'iata_code_name' => 'AKX - Aktobe Airport',
            ],
            [
                'iata_code' => 'KSN',
                'name' => 'Kostanay West Airport',
                'iata_code_name' => 'KSN - Kostanay West Airport',
            ],
            [
                'iata_code' => 'GYD',
                'name' => 'Heydar Aliyev International Airport',
                'iata_code_name' => 'GYD - Heydar Aliyev International Airport',
            ],
            [
                'iata_code' => 'GNJ',
                'name' => 'Ganja International Airport',
                'iata_code_name' => 'GNJ - Ganja International Airport',
            ],
            [
                'iata_code' => 'NAJ',
                'name' => 'Nakhchivan Airport',
                'iata_code_name' => 'NAJ - Nakhchivan Airport',
            ],
            [
                'iata_code' => 'GBB',
                'name' => 'Gabala International Airport',
                'iata_code_name' => 'GBB - Gabala International Airport',
            ],
            [
                'iata_code' => 'ZTU',
                'name' => 'Zaqatala International Airport',
                'iata_code_name' => 'ZTU - Zaqatala International Airport',
            ],
            [
                'iata_code' => 'IKU',
                'name' => 'Issyk-Kul International Airport',
                'iata_code_name' => 'IKU - Issyk-Kul International Airport',
            ],
            [
                'iata_code' => 'LWN',
                'name' => 'Shirak International Airport',
                'iata_code_name' => 'LWN - Shirak International Airport',
            ],
            [
                'iata_code' => 'EVN',
                'name' => 'Zvartnots International Airport',
                'iata_code_name' => 'EVN - Zvartnots International Airport',
            ],
            [
                'iata_code' => 'YKS',
                'name' => 'Yakutsk Airport',
                'iata_code_name' => 'YKS - Yakutsk Airport',
            ],
            [
                'iata_code' => 'NER',
                'name' => 'Chulman Airport',
                'iata_code_name' => 'NER - Chulman Airport',
            ],
            [
                'iata_code' => 'MQJ',
                'name' => 'Moma Airport',
                'iata_code_name' => 'MQJ - Moma Airport',
            ],
            [
                'iata_code' => 'GYG',
                'name' => 'Magan Airport',
                'iata_code_name' => 'GYG - Magan Airport',
            ],
            [
                'iata_code' => 'OLZ',
                'name' => 'Olyokminsk Airport',
                'iata_code_name' => 'OLZ - Olyokminsk Airport',
            ],
            [
                'iata_code' => 'USR',
                'name' => 'Ust-Nera Airport',
                'iata_code_name' => 'USR - Ust-Nera Airport',
            ],
            [
                'iata_code' => 'VYI',
                'name' => 'Vilyuisk Airport',
                'iata_code_name' => 'VYI - Vilyuisk Airport',
            ],
            [
                'iata_code' => 'ULK',
                'name' => 'Lensk Airport',
                'iata_code_name' => 'ULK - Lensk Airport',
            ],
            [
                'iata_code' => 'PYJ',
                'name' => 'Polyarny Airport',
                'iata_code_name' => 'PYJ - Polyarny Airport',
            ],
            [
                'iata_code' => 'MJZ',
                'name' => 'Mirny Airport',
                'iata_code_name' => 'MJZ - Mirny Airport',
            ],
            [
                'iata_code' => 'SYS',
                'name' => 'Saskylakh Airport',
                'iata_code_name' => 'SYS - Saskylakh Airport',
            ],
            [
                'iata_code' => 'BGN',
                'name' => 'Belaya Gora Airport',
                'iata_code_name' => 'BGN - Belaya Gora Airport',
            ],
            [
                'iata_code' => 'SEK',
                'name' => 'Srednekolymsk Airport',
                'iata_code_name' => 'SEK - Srednekolymsk Airport',
            ],
            [
                'iata_code' => 'CKH',
                'name' => 'Chokurdakh Airport',
                'iata_code_name' => 'CKH - Chokurdakh Airport',
            ],
            [
                'iata_code' => 'CYX',
                'name' => 'Cherskiy Airport',
                'iata_code_name' => 'CYX - Cherskiy Airport',
            ],
            [
                'iata_code' => 'IKS',
                'name' => 'Tiksi Airport',
                'iata_code_name' => 'IKS - Tiksi Airport',
            ],
            [
                'iata_code' => 'ZKP',
                'name' => 'Zyryanka Airport',
                'iata_code_name' => 'ZKP - Zyryanka Airport',
            ],
            [
                'iata_code' => 'ZIX',
                'name' => 'Zhigansk Airport',
                'iata_code_name' => 'ZIX - Zhigansk Airport',
            ],
            [
                'iata_code' => 'KUT',
                'name' => 'David the Builder Kutaisi International Airport',
                'iata_code_name' => 'KUT - David the Builder Kutaisi International Airport',
            ],
            [
                'iata_code' => 'SUI',
                'name' => 'Sukhumi Babushara /  Vladislav Ardzinba International Airport',
                'iata_code_name' => 'SUI - Sukhumi Babushara /  Vladislav Ardzinba International Airport',
            ],
            [
                'iata_code' => 'TBS',
                'name' => 'Tbilisi International Airport',
                'iata_code_name' => 'TBS - Tbilisi International Airport',
            ],
            [
                'iata_code' => 'BQS',
                'name' => 'Ignatyevo Airport',
                'iata_code_name' => 'BQS - Ignatyevo Airport',
            ],
            [
                'iata_code' => 'KHV',
                'name' => 'Khabarovsk Novy Airport',
                'iata_code_name' => 'KHV - Khabarovsk Novy Airport',
            ],
            [
                'iata_code' => 'KXK',
                'name' => 'Komsomolsk-on-Amur Airport',
                'iata_code_name' => 'KXK - Komsomolsk-on-Amur Airport',
            ],
            [
                'iata_code' => 'GVN',
                'name' => 'Sovetskaya Gavan (Maygatka) Airport',
                'iata_code_name' => 'GVN - Sovetskaya Gavan (Maygatka) Airport',
            ],
            [
                'iata_code' => 'DYR',
                'name' => 'Ugolny Yuri Ryktheu Airport',
                'iata_code_name' => 'DYR - Ugolny Yuri Ryktheu Airport',
            ],
            [
                'iata_code' => 'PVS',
                'name' => 'Provideniya Bay Airport',
                'iata_code_name' => 'PVS - Provideniya Bay Airport',
            ],
            [
                'iata_code' => 'KPW',
                'name' => 'Keperveem Airport',
                'iata_code_name' => 'KPW - Keperveem Airport',
            ],
            [
                'iata_code' => 'GDX',
                'name' => 'Sokol Airport',
                'iata_code_name' => 'GDX - Sokol Airport',
            ],
            [
                'iata_code' => 'PWE',
                'name' => 'Pevek Airport',
                'iata_code_name' => 'PWE - Pevek Airport',
            ],
            [
                'iata_code' => 'SWV',
                'name' => 'Severo-Evensk Airport',
                'iata_code_name' => 'SWV - Severo-Evensk Airport',
            ],
            [
                'iata_code' => 'NLI',
                'name' => 'Nikolayevsk-na-Amure Airport',
                'iata_code_name' => 'NLI - Nikolayevsk-na-Amure Airport',
            ],
            [
                'iata_code' => 'OHO',
                'name' => 'Okhotsk Airport',
                'iata_code_name' => 'OHO - Okhotsk Airport',
            ],
            [
                'iata_code' => 'PKC',
                'name' => 'Yelizovo Airport',
                'iata_code_name' => 'PKC - Yelizovo Airport',
            ],
            [
                'iata_code' => 'UUS',
                'name' => 'Yuzhno-Sakhalinsk Airport',
                'iata_code_name' => 'UUS - Yuzhno-Sakhalinsk Airport',
            ],
            [
                'iata_code' => 'VVO',
                'name' => 'Vladivostok International Airport',
                'iata_code_name' => 'VVO - Vladivostok International Airport',
            ],
            [
                'iata_code' => 'HTA',
                'name' => 'Chita-Kadala International Airport',
                'iata_code_name' => 'HTA - Chita-Kadala International Airport',
            ],
            [
                'iata_code' => 'BTK',
                'name' => 'Bratsk Airport',
                'iata_code_name' => 'BTK - Bratsk Airport',
            ],
            [
                'iata_code' => 'IKT',
                'name' => 'Irkutsk International Airport',
                'iata_code_name' => 'IKT - Irkutsk International Airport',
            ],
            [
                'iata_code' => 'UKX',
                'name' => 'Ust-Kut Airport',
                'iata_code_name' => 'UKX - Ust-Kut Airport',
            ],
            [
                'iata_code' => 'UUD',
                'name' => 'Baikal International Airport',
                'iata_code_name' => 'UUD - Baikal International Airport',
            ],
            [
                'iata_code' => 'KBP',
                'name' => 'Boryspil International Airport',
                'iata_code_name' => 'KBP - Boryspil International Airport',
            ],
            [
                'iata_code' => 'MPW',
                'name' => 'Mariupol International Airport',
                'iata_code_name' => 'MPW - Mariupol International Airport',
            ],
            [
                'iata_code' => 'ERD',
                'name' => 'Berdyansk Airport',
                'iata_code_name' => 'ERD - Berdyansk Airport',
            ],
            [
                'iata_code' => 'DNK',
                'name' => 'Dnipro International Airport',
                'iata_code_name' => 'DNK - Dnipro International Airport',
            ],
            [
                'iata_code' => 'OZH',
                'name' => 'Zaporizhzhia International Airport',
                'iata_code_name' => 'OZH - Zaporizhzhia International Airport',
            ],
            [
                'iata_code' => 'KWG',
                'name' => 'Kryvyi Rih International Airport',
                'iata_code_name' => 'KWG - Kryvyi Rih International Airport',
            ],
            [
                'iata_code' => 'UKS',
                'name' => 'Sevastopol International Airport / Belbek Air Base',
                'iata_code_name' => 'UKS - Sevastopol International Airport / Belbek Air Base',
            ],
            [
                'iata_code' => 'SIP',
                'name' => 'Simferopol International Airport',
                'iata_code_name' => 'SIP - Simferopol International Airport',
            ],
            [
                'iata_code' => 'HRK',
                'name' => 'Kharkiv International Airport',
                'iata_code_name' => 'HRK - Kharkiv International Airport',
            ],
            [
                'iata_code' => 'CKC',
                'name' => 'Cherkasy International Airport',
                'iata_code_name' => 'CKC - Cherkasy International Airport',
            ],
            [
                'iata_code' => 'IEV',
                'name' => 'Ihor Sikorsky Kyiv International Airport (Zhuliany)',
                'iata_code_name' => 'IEV - Ihor Sikorsky Kyiv International Airport (Zhuliany)',
            ],
            [
                'iata_code' => 'HMJ',
                'name' => 'Khmelnytskyi Airport',
                'iata_code_name' => 'HMJ - Khmelnytskyi Airport',
            ],
            [
                'iata_code' => 'IFO',
                'name' => 'Ivano-Frankivsk International Airport',
                'iata_code_name' => 'IFO - Ivano-Frankivsk International Airport',
            ],
            [
                'iata_code' => 'LWO',
                'name' => 'Lviv International Airport',
                'iata_code_name' => 'LWO - Lviv International Airport',
            ],
            [
                'iata_code' => 'CWC',
                'name' => 'Chernivtsi International Airport',
                'iata_code_name' => 'CWC - Chernivtsi International Airport',
            ],
            [
                'iata_code' => 'RWN',
                'name' => 'Rivne International Airport',
                'iata_code_name' => 'RWN - Rivne International Airport',
            ],
            [
                'iata_code' => 'UDJ',
                'name' => 'Uzhhorod International Airport',
                'iata_code_name' => 'UDJ - Uzhhorod International Airport',
            ],
            [
                'iata_code' => 'KHE',
                'name' => 'Kherson International Airport',
                'iata_code_name' => 'KHE - Kherson International Airport',
            ],
            [
                'iata_code' => 'NLV',
                'name' => 'Mykolaiv International Airport',
                'iata_code_name' => 'NLV - Mykolaiv International Airport',
            ],
            [
                'iata_code' => 'ODS',
                'name' => 'Odessa International Airport',
                'iata_code_name' => 'ODS - Odessa International Airport',
            ],
            [
                'iata_code' => 'VIN',
                'name' => 'Vinnytsia/Gavyryshivka International Airport',
                'iata_code_name' => 'VIN - Vinnytsia/Gavyryshivka International Airport',
            ],
            [
                'iata_code' => 'ARH',
                'name' => 'Talagi Airport',
                'iata_code_name' => 'ARH - Talagi Airport',
            ],
            [
                'iata_code' => 'VKV',
                'name' => 'Vaskovo Airport',
                'iata_code_name' => 'VKV - Vaskovo Airport',
            ],
            [
                'iata_code' => 'NNM',
                'name' => 'Naryan Mar Airport',
                'iata_code_name' => 'NNM - Naryan Mar Airport',
            ],
            [
                'iata_code' => 'AMV',
                'name' => 'Amderma Airport',
                'iata_code_name' => 'AMV - Amderma Airport',
            ],
            [
                'iata_code' => 'KSZ',
                'name' => 'Kotlas Airport',
                'iata_code_name' => 'KSZ - Kotlas Airport',
            ],
            [
                'iata_code' => 'LED',
                'name' => 'Pulkovo Airport',
                'iata_code_name' => 'LED - Pulkovo Airport',
            ],
            [
                'iata_code' => 'MMK',
                'name' => 'Murmansk Airport',
                'iata_code_name' => 'MMK - Murmansk Airport',
            ],
            [
                'iata_code' => 'PKV',
                'name' => 'Pskov Airport',
                'iata_code_name' => 'PKV - Pskov Airport',
            ],
            [
                'iata_code' => 'PES',
                'name' => 'Petrozavodsk Airport',
                'iata_code_name' => 'PES - Petrozavodsk Airport',
            ],
            [
                'iata_code' => 'CEE',
                'name' => 'Cherepovets Airport',
                'iata_code_name' => 'CEE - Cherepovets Airport',
            ],
            [
                'iata_code' => 'VUS',
                'name' => 'Velikiy Ustyug Airport',
                'iata_code_name' => 'VUS - Velikiy Ustyug Airport',
            ],
            [
                'iata_code' => 'VGD',
                'name' => 'Vologda Airport',
                'iata_code_name' => 'VGD - Vologda Airport',
            ],
            [
                'iata_code' => 'BQT',
                'name' => 'Brest Airport',
                'iata_code_name' => 'BQT - Brest Airport',
            ],
            [
                'iata_code' => 'GME',
                'name' => 'Gomel Airport',
                'iata_code_name' => 'GME - Gomel Airport',
            ],
            [
                'iata_code' => 'VTB',
                'name' => 'Vitebsk Vostochny Airport',
                'iata_code_name' => 'VTB - Vitebsk Vostochny Airport',
            ],
            [
                'iata_code' => 'KGD',
                'name' => 'Khrabrovo Airport',
                'iata_code_name' => 'KGD - Khrabrovo Airport',
            ],
            [
                'iata_code' => 'GNA',
                'name' => 'Hrodna Airport',
                'iata_code_name' => 'GNA - Hrodna Airport',
            ],
            [
                'iata_code' => 'MSQ',
                'name' => 'Minsk National Airport',
                'iata_code_name' => 'MSQ - Minsk National Airport',
            ],
            [
                'iata_code' => 'MVQ',
                'name' => 'Mogilev Airport',
                'iata_code_name' => 'MVQ - Mogilev Airport',
            ],
            [
                'iata_code' => 'ABA',
                'name' => 'Abakan International Airport',
                'iata_code_name' => 'ABA - Abakan International Airport',
            ],
            [
                'iata_code' => 'BAX',
                'name' => 'Barnaul Airport',
                'iata_code_name' => 'BAX - Barnaul Airport',
            ],
            [
                'iata_code' => 'RGK',
                'name' => 'Gorno-Altaysk Airport',
                'iata_code_name' => 'RGK - Gorno-Altaysk Airport',
            ],
            [
                'iata_code' => 'KEJ',
                'name' => 'Kemerovo Airport',
                'iata_code_name' => 'KEJ - Kemerovo Airport',
            ],
            [
                'iata_code' => 'BKA',
                'name' => 'Baykit Airport',
                'iata_code_name' => 'BKA - Baykit Airport',
            ],
            [
                'iata_code' => 'EIE',
                'name' => 'Yeniseysk Airport',
                'iata_code_name' => 'EIE - Yeniseysk Airport',
            ],
            [
                'iata_code' => 'TGP',
                'name' => 'Podkamennaya Tunguska Airport',
                'iata_code_name' => 'TGP - Podkamennaya Tunguska Airport',
            ],
            [
                'iata_code' => 'VEO',
                'name' => 'Severo-Yeniseysk Airport',
                'iata_code_name' => 'VEO - Severo-Yeniseysk Airport',
            ],
            [
                'iata_code' => 'VAQ',
                'name' => 'Vanavara Airport',
                'iata_code_name' => 'VAQ - Vanavara Airport',
            ],
            [
                'iata_code' => 'KJA',
                'name' => 'Krasnoyarsk International Airport',
                'iata_code_name' => 'KJA - Krasnoyarsk International Airport',
            ],
            [
                'iata_code' => 'KCY',
                'name' => 'Krasnoyarsk Cheremshanka Airport',
                'iata_code_name' => 'KCY - Krasnoyarsk Cheremshanka Airport',
            ],
            [
                'iata_code' => 'ACS',
                'name' => 'Achinsk Airport',
                'iata_code_name' => 'ACS - Achinsk Airport',
            ],
            [
                'iata_code' => 'KYZ',
                'name' => 'Kyzyl Airport',
                'iata_code_name' => 'KYZ - Kyzyl Airport',
            ],
            [
                'iata_code' => 'OVB',
                'name' => 'Novosibirsk Tolmachevo Airport',
                'iata_code_name' => 'OVB - Novosibirsk Tolmachevo Airport',
            ],
            [
                'iata_code' => 'OMS',
                'name' => 'Omsk Central Airport',
                'iata_code_name' => 'OMS - Omsk Central Airport',
            ],
            [
                'iata_code' => 'SWT',
                'name' => 'Strezhevoy Airport',
                'iata_code_name' => 'SWT - Strezhevoy Airport',
            ],
            [
                'iata_code' => 'TOF',
                'name' => 'Bogashevo Airport',
                'iata_code_name' => 'TOF - Bogashevo Airport',
            ],
            [
                'iata_code' => 'NOZ',
                'name' => 'Spichenkovo Airport',
                'iata_code_name' => 'NOZ - Spichenkovo Airport',
            ],
            [
                'iata_code' => 'DKS',
                'name' => 'Dikson Airport',
                'iata_code_name' => 'DKS - Dikson Airport',
            ],
            [
                'iata_code' => 'HTG',
                'name' => 'Khatanga Airport',
                'iata_code_name' => 'HTG - Khatanga Airport',
            ],
            [
                'iata_code' => 'SES',
                'name' => 'Svetlogorsk Airport',
                'iata_code_name' => 'SES - Svetlogorsk Airport',
            ],
            [
                'iata_code' => 'IAA',
                'name' => 'Igarka Airport',
                'iata_code_name' => 'IAA - Igarka Airport',
            ],
            [
                'iata_code' => 'NSK',
                'name' => 'Norilsk-Alykel Airport',
                'iata_code_name' => 'NSK - Norilsk-Alykel Airport',
            ],
            [
                'iata_code' => 'AAQ',
                'name' => 'Anapa Vityazevo Airport',
                'iata_code_name' => 'AAQ - Anapa Vityazevo Airport',
            ],
            [
                'iata_code' => 'GDZ',
                'name' => 'Gelendzhik Airport',
                'iata_code_name' => 'GDZ - Gelendzhik Airport',
            ],
            [
                'iata_code' => 'KRR',
                'name' => 'Krasnodar Pashkovsky International Airport',
                'iata_code_name' => 'KRR - Krasnodar Pashkovsky International Airport',
            ],
            [
                'iata_code' => 'GRV',
                'name' => 'Grozny Airport',
                'iata_code_name' => 'GRV - Grozny Airport',
            ],
            [
                'iata_code' => 'MCX',
                'name' => 'Makhachkala Uytash International Airport',
                'iata_code_name' => 'MCX - Makhachkala Uytash International Airport',
            ],
            [
                'iata_code' => 'MRV',
                'name' => 'Mineralnyye Vody Airport',
                'iata_code_name' => 'MRV - Mineralnyye Vody Airport',
            ],
            [
                'iata_code' => 'NAL',
                'name' => 'Nalchik Airport',
                'iata_code_name' => 'NAL - Nalchik Airport',
            ],
            [
                'iata_code' => 'OGZ',
                'name' => 'Vladikavkaz Beslan International Airport',
                'iata_code_name' => 'OGZ - Vladikavkaz Beslan International Airport',
            ],
            [
                'iata_code' => 'IGT',
                'name' => 'Magas Airport',
                'iata_code_name' => 'IGT - Magas Airport',
            ],
            [
                'iata_code' => 'STW',
                'name' => 'Stavropol Shpakovskoye Airport',
                'iata_code_name' => 'STW - Stavropol Shpakovskoye Airport',
            ],
            [
                'iata_code' => 'ROV',
                'name' => 'Platov International Airport',
                'iata_code_name' => 'ROV - Platov International Airport',
            ],
            [
                'iata_code' => 'TGK',
                'name' => 'Taganrog Yuzhny Airport',
                'iata_code_name' => 'TGK - Taganrog Yuzhny Airport',
            ],
            [
                'iata_code' => 'AER',
                'name' => 'Sochi International Airport',
                'iata_code_name' => 'AER - Sochi International Airport',
            ],
            [
                'iata_code' => 'ASF',
                'name' => 'Astrakhan Narimanovo Boris M. Kustodiev International Airport',
                'iata_code_name' => 'ASF - Astrakhan Narimanovo Boris M. Kustodiev International Airport',
            ],
            [
                'iata_code' => 'ESL',
                'name' => 'Elista Airport',
                'iata_code_name' => 'ESL - Elista Airport',
            ],
            [
                'iata_code' => 'VOG',
                'name' => 'Volgograd International Airport',
                'iata_code_name' => 'VOG - Volgograd International Airport',
            ],
            [
                'iata_code' => 'CEK',
                'name' => 'Chelyabinsk Balandino Airport',
                'iata_code_name' => 'CEK - Chelyabinsk Balandino Airport',
            ],
            [
                'iata_code' => 'MQF',
                'name' => 'Magnitogorsk International Airport',
                'iata_code_name' => 'MQF - Magnitogorsk International Airport',
            ],
            [
                'iata_code' => 'SBT',
                'name' => 'Sabetta International Airport',
                'iata_code_name' => 'SBT - Sabetta International Airport',
            ],
            [
                'iata_code' => 'BVJ',
                'name' => 'Bovanenkovo Airport',
                'iata_code_name' => 'BVJ - Bovanenkovo Airport',
            ],
            [
                'iata_code' => 'SLY',
                'name' => 'Salekhard Airport',
                'iata_code_name' => 'SLY - Salekhard Airport',
            ],
            [
                'iata_code' => 'EZV',
                'name' => 'Berezovo Airport',
                'iata_code_name' => 'EZV - Berezovo Airport',
            ],
            [
                'iata_code' => 'HMA',
                'name' => 'Khanty Mansiysk Airport',
                'iata_code_name' => 'HMA - Khanty Mansiysk Airport',
            ],
            [
                'iata_code' => 'NYA',
                'name' => 'Nyagan Airport',
                'iata_code_name' => 'NYA - Nyagan Airport',
            ],
            [
                'iata_code' => 'EYK',
                'name' => 'Beloyarskiy Airport',
                'iata_code_name' => 'EYK - Beloyarskiy Airport',
            ],
            [
                'iata_code' => 'OVS',
                'name' => 'Sovetskiy Airport',
                'iata_code_name' => 'OVS - Sovetskiy Airport',
            ],
            [
                'iata_code' => 'URJ',
                'name' => 'Uray Airport',
                'iata_code_name' => 'URJ - Uray Airport',
            ],
            [
                'iata_code' => 'IJK',
                'name' => 'Izhevsk Airport',
                'iata_code_name' => 'IJK - Izhevsk Airport',
            ],
            [
                'iata_code' => 'KVX',
                'name' => 'Pobedilovo Airport',
                'iata_code_name' => 'KVX - Pobedilovo Airport',
            ],
            [
                'iata_code' => 'NYM',
                'name' => 'Nadym Airport',
                'iata_code_name' => 'NYM - Nadym Airport',
            ],
            [
                'iata_code' => 'NUX',
                'name' => 'Novy Urengoy Airport',
                'iata_code_name' => 'NUX - Novy Urengoy Airport',
            ],
            [
                'iata_code' => 'NJC',
                'name' => 'Nizhnevartovsk Airport',
                'iata_code_name' => 'NJC - Nizhnevartovsk Airport',
            ],
            [
                'iata_code' => 'PEE',
                'name' => 'Perm International Airport',
                'iata_code_name' => 'PEE - Perm International Airport',
            ],
            [
                'iata_code' => 'KGP',
                'name' => 'Kogalym International Airport',
                'iata_code_name' => 'KGP - Kogalym International Airport',
            ],
            [
                'iata_code' => 'NFG',
                'name' => 'Nefteyugansk Airport',
                'iata_code_name' => 'NFG - Nefteyugansk Airport',
            ],
            [
                'iata_code' => 'NOJ',
                'name' => 'Noyabrsk Airport',
                'iata_code_name' => 'NOJ - Noyabrsk Airport',
            ],
            [
                'iata_code' => 'SGC',
                'name' => 'Surgut Airport',
                'iata_code_name' => 'SGC - Surgut Airport',
            ],
            [
                'iata_code' => 'SVX',
                'name' => 'Koltsovo Airport',
                'iata_code_name' => 'SVX - Koltsovo Airport',
            ],
            [
                'iata_code' => 'RMZ',
                'name' => 'Remezov Airport',
                'iata_code_name' => 'RMZ - Remezov Airport',
            ],
            [
                'iata_code' => 'TJM',
                'name' => 'Roshchino International Airport',
                'iata_code_name' => 'TJM - Roshchino International Airport',
            ],
            [
                'iata_code' => 'KRO',
                'name' => 'Kurgan Airport',
                'iata_code_name' => 'KRO - Kurgan Airport',
            ],
            [
                'iata_code' => 'ASB',
                'name' => 'Ashgabat International Airport',
                'iata_code_name' => 'ASB - Ashgabat International Airport',
            ],
            [
                'iata_code' => 'KRW',
                'name' => 'Turkmenbashi International Airport',
                'iata_code_name' => 'KRW - Turkmenbashi International Airport',
            ],
            [
                'iata_code' => 'MYP',
                'name' => 'Mary International Airport',
                'iata_code_name' => 'MYP - Mary International Airport',
            ],
            [
                'iata_code' => 'TAZ',
                'name' => 'Da艧oguz Airport',
                'iata_code_name' => 'TAZ - Da艧oguz Airport',
            ],
            [
                'iata_code' => 'CRZ',
                'name' => 'T眉rkmenabat International Airport',
                'iata_code_name' => 'CRZ - T眉rkmenabat International Airport',
            ],
            [
                'iata_code' => 'DYU',
                'name' => 'Dushanbe International Airport',
                'iata_code_name' => 'DYU - Dushanbe International Airport',
            ],
            [
                'iata_code' => 'TJU',
                'name' => 'Kulob Airport',
                'iata_code_name' => 'TJU - Kulob Airport',
            ],
            [
                'iata_code' => 'LBD',
                'name' => 'Khujand Airport',
                'iata_code_name' => 'LBD - Khujand Airport',
            ],
            [
                'iata_code' => 'KQT',
                'name' => 'Qurghonteppa International Airport',
                'iata_code_name' => 'KQT - Qurghonteppa International Airport',
            ],
            [
                'iata_code' => 'AZN',
                'name' => 'Andizhan Airport',
                'iata_code_name' => 'AZN - Andizhan Airport',
            ],
            [
                'iata_code' => 'FEG',
                'name' => 'Fergana International Airport',
                'iata_code_name' => 'FEG - Fergana International Airport',
            ],
            [
                'iata_code' => 'NCU',
                'name' => 'Nukus Airport',
                'iata_code_name' => 'NCU - Nukus Airport',
            ],
            [
                'iata_code' => 'UGC',
                'name' => 'Urgench Airport',
                'iata_code_name' => 'UGC - Urgench Airport',
            ],
            [
                'iata_code' => 'NVI',
                'name' => 'Navoi Airport',
                'iata_code_name' => 'NVI - Navoi Airport',
            ],
            [
                'iata_code' => 'BHK',
                'name' => 'Bukhara International Airport',
                'iata_code_name' => 'BHK - Bukhara International Airport',
            ],
            [
                'iata_code' => 'SKD',
                'name' => 'Samarkand Airport',
                'iata_code_name' => 'SKD - Samarkand Airport',
            ],
            [
                'iata_code' => 'TMJ',
                'name' => 'Termez Airport',
                'iata_code_name' => 'TMJ - Termez Airport',
            ],
            [
                'iata_code' => 'TAS',
                'name' => 'Tashkent International Airport',
                'iata_code_name' => 'TAS - Tashkent International Airport',
            ],
            [
                'iata_code' => 'OMN',
                'name' => 'Zomin Airport',
                'iata_code_name' => 'OMN - Zomin Airport',
            ],
            [
                'iata_code' => 'KMW',
                'name' => 'Kostroma Sokerkino Airport',
                'iata_code_name' => 'KMW - Kostroma Sokerkino Airport',
            ],
            [
                'iata_code' => 'KLF',
                'name' => 'Grabtsevo Airport',
                'iata_code_name' => 'KLF - Grabtsevo Airport',
            ],
            [
                'iata_code' => 'IWA',
                'name' => 'Ivanovo South Airport',
                'iata_code_name' => 'IWA - Ivanovo South Airport',
            ],
            [
                'iata_code' => 'RYB',
                'name' => 'Staroselye Airport',
                'iata_code_name' => 'RYB - Staroselye Airport',
            ],
            [
                'iata_code' => 'BZK',
                'name' => 'Bryansk Airport',
                'iata_code_name' => 'BZK - Bryansk Airport',
            ],
            [
                'iata_code' => 'ZIA',
                'name' => 'Zhukovsky International Airport',
                'iata_code_name' => 'ZIA - Zhukovsky International Airport',
            ],
            [
                'iata_code' => 'DME',
                'name' => 'Domodedovo International Airport',
                'iata_code_name' => 'DME - Domodedovo International Airport',
            ],
            [
                'iata_code' => 'SVO',
                'name' => 'Sheremetyevo International Airport',
                'iata_code_name' => 'SVO - Sheremetyevo International Airport',
            ],
            [
                'iata_code' => 'KLD',
                'name' => 'Migalovo Air Base',
                'iata_code_name' => 'KLD - Migalovo Air Base',
            ],
            [
                'iata_code' => 'OSF',
                'name' => 'Ostafyevo International Airport',
                'iata_code_name' => 'OSF - Ostafyevo International Airport',
            ],
            [
                'iata_code' => 'CKL',
                'name' => 'Chkalovskiy Air Base',
                'iata_code_name' => 'CKL - Chkalovskiy Air Base',
            ],
            [
                'iata_code' => 'EGO',
                'name' => 'Belgorod International Airport',
                'iata_code_name' => 'EGO - Belgorod International Airport',
            ],
            [
                'iata_code' => 'URS',
                'name' => 'Kursk East Airport',
                'iata_code_name' => 'URS - Kursk East Airport',
            ],
            [
                'iata_code' => 'LPK',
                'name' => 'Lipetsk Airport',
                'iata_code_name' => 'LPK - Lipetsk Airport',
            ],
            [
                'iata_code' => 'VOZ',
                'name' => 'Voronezh International Airport',
                'iata_code_name' => 'VOZ - Voronezh International Airport',
            ],
            [
                'iata_code' => 'TBW',
                'name' => 'Donskoye Airport',
                'iata_code_name' => 'TBW - Donskoye Airport',
            ],
            [
                'iata_code' => 'VKO',
                'name' => 'Vnukovo International Airport',
                'iata_code_name' => 'VKO - Vnukovo International Airport',
            ],
            [
                'iata_code' => 'UCT',
                'name' => 'Ukhta Airport',
                'iata_code_name' => 'UCT - Ukhta Airport',
            ],
            [
                'iata_code' => 'INA',
                'name' => 'Inta Airport',
                'iata_code_name' => 'INA - Inta Airport',
            ],
            [
                'iata_code' => 'PEX',
                'name' => 'Pechora Airport',
                'iata_code_name' => 'PEX - Pechora Airport',
            ],
            [
                'iata_code' => 'USK',
                'name' => 'Usinsk Airport',
                'iata_code_name' => 'USK - Usinsk Airport',
            ],
            [
                'iata_code' => 'VKT',
                'name' => 'Vorkuta Airport',
                'iata_code_name' => 'VKT - Vorkuta Airport',
            ],
            [
                'iata_code' => 'UTS',
                'name' => 'Ust-Tsylma Airport',
                'iata_code_name' => 'UTS - Ust-Tsylma Airport',
            ],
            [
                'iata_code' => 'SCW',
                'name' => 'Syktyvkar Airport',
                'iata_code_name' => 'SCW - Syktyvkar Airport',
            ],
            [
                'iata_code' => 'GOJ',
                'name' => 'Nizhny Novgorod / Strigino International Airport',
                'iata_code_name' => 'GOJ - Nizhny Novgorod / Strigino International Airport',
            ],
            [
                'iata_code' => 'UUA',
                'name' => 'Bugulma Airport',
                'iata_code_name' => 'UUA - Bugulma Airport',
            ],
            [
                'iata_code' => 'KZN',
                'name' => 'Kazan International Airport',
                'iata_code_name' => 'KZN - Kazan International Airport',
            ],
            [
                'iata_code' => 'NBC',
                'name' => 'Begishevo Airport',
                'iata_code_name' => 'NBC - Begishevo Airport',
            ],
            [
                'iata_code' => 'JOK',
                'name' => 'Yoshkar-Ola Airport',
                'iata_code_name' => 'JOK - Yoshkar-Ola Airport',
            ],
            [
                'iata_code' => 'CSY',
                'name' => 'Cheboksary Airport',
                'iata_code_name' => 'CSY - Cheboksary Airport',
            ],
            [
                'iata_code' => 'ULV',
                'name' => 'Ulyanovsk Baratayevka Airport',
                'iata_code_name' => 'ULV - Ulyanovsk Baratayevka Airport',
            ],
            [
                'iata_code' => 'ULY',
                'name' => 'Ulyanovsk East Airport',
                'iata_code_name' => 'ULY - Ulyanovsk East Airport',
            ],
            [
                'iata_code' => 'REN',
                'name' => 'Orenburg Central Airport',
                'iata_code_name' => 'REN - Orenburg Central Airport',
            ],
            [
                'iata_code' => 'OSW',
                'name' => 'Orsk Airport',
                'iata_code_name' => 'OSW - Orsk Airport',
            ],
            [
                'iata_code' => 'PEZ',
                'name' => 'Penza Airport',
                'iata_code_name' => 'PEZ - Penza Airport',
            ],
            [
                'iata_code' => 'SKX',
                'name' => 'Saransk Airport',
                'iata_code_name' => 'SKX - Saransk Airport',
            ],
            [
                'iata_code' => 'BWO',
                'name' => 'Balakovo Airport',
                'iata_code_name' => 'BWO - Balakovo Airport',
            ],
            [
                'iata_code' => 'GSV',
                'name' => 'Gagarin International Airport',
                'iata_code_name' => 'GSV - Gagarin International Airport',
            ],
            [
                'iata_code' => 'UFA',
                'name' => 'Ufa International Airport',
                'iata_code_name' => 'UFA - Ufa International Airport',
            ],
            [
                'iata_code' => 'KUF',
                'name' => 'Kurumoch International Airport',
                'iata_code_name' => 'KUF - Kurumoch International Airport',
            ],
            [
                'iata_code' => 'REW',
                'name' => 'Rewa Airport, Chorhata, REWA',
                'iata_code_name' => 'REW - Rewa Airport, Chorhata, REWA',
            ],
            [
                'iata_code' => 'GDB',
                'name' => 'Gondia Airport',
                'iata_code_name' => 'GDB - Gondia Airport',
            ],
            [
                'iata_code' => 'AMD',
                'name' => 'Sardar Vallabh Bhai Patel International Airport',
                'iata_code_name' => 'AMD - Sardar Vallabh Bhai Patel International Airport',
            ],
            [
                'iata_code' => 'AKD',
                'name' => 'Akola Airport',
                'iata_code_name' => 'AKD - Akola Airport',
            ],
            [
                'iata_code' => 'IXU',
                'name' => 'Aurangabad Airport',
                'iata_code_name' => 'IXU - Aurangabad Airport',
            ],
            [
                'iata_code' => 'BOM',
                'name' => 'Chhatrapati Shivaji International Airport',
                'iata_code_name' => 'BOM - Chhatrapati Shivaji International Airport',
            ],
            [
                'iata_code' => 'BHJ',
                'name' => 'Bhuj Airport',
                'iata_code_name' => 'BHJ - Bhuj Airport',
            ],
            [
                'iata_code' => 'IXG',
                'name' => 'Belagavi Airport',
                'iata_code_name' => 'IXG - Belagavi Airport',
            ],
            [
                'iata_code' => 'BDQ',
                'name' => 'Vadodara Airport',
                'iata_code_name' => 'BDQ - Vadodara Airport',
            ],
            [
                'iata_code' => 'BHO',
                'name' => 'Raja Bhoj International Airport',
                'iata_code_name' => 'BHO - Raja Bhoj International Airport',
            ],
            [
                'iata_code' => 'BHU',
                'name' => 'Bhavnagar Airport',
                'iata_code_name' => 'BHU - Bhavnagar Airport',
            ],
            [
                'iata_code' => 'NMB',
                'name' => 'Daman Airport',
                'iata_code_name' => 'NMB - Daman Airport',
            ],
            [
                'iata_code' => 'HBX',
                'name' => 'Hubli Airport',
                'iata_code_name' => 'HBX - Hubli Airport',
            ],
            [
                'iata_code' => 'HSR',
                'name' => 'Rajkot International Airport',
                'iata_code_name' => 'HSR - Rajkot International Airport',
            ],
            [
                'iata_code' => 'IDR',
                'name' => 'Devi Ahilyabai Holkar Airport',
                'iata_code_name' => 'IDR - Devi Ahilyabai Holkar Airport',
            ],
            [
                'iata_code' => 'JLR',
                'name' => 'Jabalpur Airport',
                'iata_code_name' => 'JLR - Jabalpur Airport',
            ],
            [
                'iata_code' => 'JGA',
                'name' => 'Jamnagar Airport',
                'iata_code_name' => 'JGA - Jamnagar Airport',
            ],
            [
                'iata_code' => 'IXY',
                'name' => 'Kandla Airport',
                'iata_code_name' => 'IXY - Kandla Airport',
            ],
            [
                'iata_code' => 'HJR',
                'name' => 'Khajuraho Airport',
                'iata_code_name' => 'HJR - Khajuraho Airport',
            ],
            [
                'iata_code' => 'KLH',
                'name' => 'Kolhapur Airport',
                'iata_code_name' => 'KLH - Kolhapur Airport',
            ],
            [
                'iata_code' => 'IXK',
                'name' => 'Keshod Airport',
                'iata_code_name' => 'IXK - Keshod Airport',
            ],
            [
                'iata_code' => 'LTU',
                'name' => 'Murod Kond Airport',
                'iata_code_name' => 'LTU - Murod Kond Airport',
            ],
            [
                'iata_code' => 'NDC',
                'name' => 'Nanded Airport',
                'iata_code_name' => 'NDC - Nanded Airport',
            ],
            [
                'iata_code' => 'NAG',
                'name' => 'Dr. Babasaheb Ambedkar International Airport',
                'iata_code_name' => 'NAG - Dr. Babasaheb Ambedkar International Airport',
            ],
            [
                'iata_code' => 'ISK',
                'name' => 'Nashik Airport',
                'iata_code_name' => 'ISK - Nashik Airport',
            ],
            [
                'iata_code' => 'PNQ',
                'name' => 'Pune Airport / Lohagaon Air Force Station',
                'iata_code_name' => 'PNQ - Pune Airport / Lohagaon Air Force Station',
            ],
            [
                'iata_code' => 'PBD',
                'name' => 'Porbandar Airport',
                'iata_code_name' => 'PBD - Porbandar Airport',
            ],
            [
                'iata_code' => 'RTC',
                'name' => 'Ratnagiri Airport',
                'iata_code_name' => 'RTC - Ratnagiri Airport',
            ],
            [
                'iata_code' => 'RAJ',
                'name' => 'Rajkot Airport',
                'iata_code_name' => 'RAJ - Rajkot Airport',
            ],
            [
                'iata_code' => 'RPR',
                'name' => 'Swami Vivekananda Airport',
                'iata_code_name' => 'RPR - Swami Vivekananda Airport',
            ],
            [
                'iata_code' => 'SAG',
                'name' => 'Shirdi Airport',
                'iata_code_name' => 'SAG - Shirdi Airport',
            ],
            [
                'iata_code' => 'SSE',
                'name' => 'Solapur Airport',
                'iata_code_name' => 'SSE - Solapur Airport',
            ],
            [
                'iata_code' => 'STV',
                'name' => 'Surat Airport',
                'iata_code_name' => 'STV - Surat Airport',
            ],
            [
                'iata_code' => 'UDR',
                'name' => 'Maharana Pratap Airport',
                'iata_code_name' => 'UDR - Maharana Pratap Airport',
            ],
            [
                'iata_code' => 'CMB',
                'name' => 'Bandaranaike International Colombo Airport',
                'iata_code_name' => 'CMB - Bandaranaike International Colombo Airport',
            ],
            [
                'iata_code' => 'ACJ',
                'name' => 'Anuradhapura Airport',
                'iata_code_name' => 'ACJ - Anuradhapura Airport',
            ],
            [
                'iata_code' => 'BTC',
                'name' => 'Batticaloa Airport',
                'iata_code_name' => 'BTC - Batticaloa Airport',
            ],
            [
                'iata_code' => 'RML',
                'name' => 'Colombo Ratmalana Airport',
                'iata_code_name' => 'RML - Colombo Ratmalana Airport',
            ],
            [
                'iata_code' => 'ADP',
                'name' => 'Ampara Airport',
                'iata_code_name' => 'ADP - Ampara Airport',
            ],
            [
                'iata_code' => 'HIM',
                'name' => 'Hingurakgoda Air Force Base',
                'iata_code_name' => 'HIM - Hingurakgoda Air Force Base',
            ],
            [
                'iata_code' => 'JAF',
                'name' => 'Jaffna International Airport',
                'iata_code_name' => 'JAF - Jaffna International Airport',
            ],
            [
                'iata_code' => 'KCT',
                'name' => 'Koggala Airport',
                'iata_code_name' => 'KCT - Koggala Airport',
            ],
            [
                'iata_code' => 'TRR',
                'name' => 'China Bay Airport',
                'iata_code_name' => 'TRR - China Bay Airport',
            ],
            [
                'iata_code' => 'HRI',
                'name' => 'Mattala Rajapaksa International Airport',
                'iata_code_name' => 'HRI - Mattala Rajapaksa International Airport',
            ],
            [
                'iata_code' => 'BBM',
                'name' => 'Battambang Airport',
                'iata_code_name' => 'BBM - Battambang Airport',
            ],
            [
                'iata_code' => 'KZC',
                'name' => 'Kampong Chhnang Airport',
                'iata_code_name' => 'KZC - Kampong Chhnang Airport',
            ],
            [
                'iata_code' => 'PNH',
                'name' => 'Phnom Penh International Airport',
                'iata_code_name' => 'PNH - Phnom Penh International Airport',
            ],
            [
                'iata_code' => 'RBE',
                'name' => 'Ratanakiri Airport',
                'iata_code_name' => 'RBE - Ratanakiri Airport',
            ],
            [
                'iata_code' => 'SAI',
                'name' => 'Siem Reap-Angkor International Airport',
                'iata_code_name' => 'SAI - Siem Reap-Angkor International Airport',
            ],
            [
                'iata_code' => 'IXV',
                'name' => 'Along Airport',
                'iata_code_name' => 'IXV - Along Airport',
            ],
            [
                'iata_code' => 'IXA',
                'name' => 'Agartala - Maharaja Bir Bikram Airport',
                'iata_code_name' => 'IXA - Agartala - Maharaja Bir Bikram Airport',
            ],
            [
                'iata_code' => 'IXB',
                'name' => 'Bagdogra Airport',
                'iata_code_name' => 'IXB - Bagdogra Airport',
            ],
            [
                'iata_code' => 'SHL',
                'name' => 'Shillong Airport',
                'iata_code_name' => 'SHL - Shillong Airport',
            ],
            [
                'iata_code' => 'VNS',
                'name' => 'Lal Bahadur Shastri Airport',
                'iata_code_name' => 'VNS - Lal Bahadur Shastri Airport',
            ],
            [
                'iata_code' => 'BBI',
                'name' => 'Biju Patnaik International Airport',
                'iata_code_name' => 'BBI - Biju Patnaik International Airport',
            ],
            [
                'iata_code' => 'PAB',
                'name' => 'Bilaspur Airport',
                'iata_code_name' => 'PAB - Bilaspur Airport',
            ],
            [
                'iata_code' => 'CCU',
                'name' => 'Netaji Subhash Chandra Bose International Airport',
                'iata_code_name' => 'CCU - Netaji Subhash Chandra Bose International Airport',
            ],
            [
                'iata_code' => 'DBD',
                'name' => 'Dhanbad Airport',
                'iata_code_name' => 'DBD - Dhanbad Airport',
            ],
            [
                'iata_code' => 'RDP',
                'name' => 'Kazi Nazrul Islam Airport',
                'iata_code_name' => 'RDP - Kazi Nazrul Islam Airport',
            ],
            [
                'iata_code' => 'DBR',
                'name' => 'Darbhanga Airport',
                'iata_code_name' => 'DBR - Darbhanga Airport',
            ],
            [
                'iata_code' => 'GOP',
                'name' => 'Gorakhpur Airport',
                'iata_code_name' => 'GOP - Gorakhpur Airport',
            ],
            [
                'iata_code' => 'GAU',
                'name' => 'Lokpriya Gopinath Bordoloi International Airport',
                'iata_code_name' => 'GAU - Lokpriya Gopinath Bordoloi International Airport',
            ],
            [
                'iata_code' => 'GAY',
                'name' => 'Gaya Airport',
                'iata_code_name' => 'GAY - Gaya Airport',
            ],
            [
                'iata_code' => 'IMF',
                'name' => 'Imphal Airport',
                'iata_code_name' => 'IMF - Imphal Airport',
            ],
            [
                'iata_code' => 'IXW',
                'name' => 'Sonari Airport',
                'iata_code_name' => 'IXW - Sonari Airport',
            ],
            [
                'iata_code' => 'JRH',
                'name' => 'Jorhat Airport',
                'iata_code_name' => 'JRH - Jorhat Airport',
            ],
            [
                'iata_code' => 'KBK',
                'name' => 'Kushinagar International Airport',
                'iata_code_name' => 'KBK - Kushinagar International Airport',
            ],
            [
                'iata_code' => 'IXH',
                'name' => 'Kailashahar Airport',
                'iata_code_name' => 'IXH - Kailashahar Airport',
            ],
            [
                'iata_code' => 'IXS',
                'name' => 'Silchar Airport',
                'iata_code_name' => 'IXS - Silchar Airport',
            ],
            [
                'iata_code' => 'AJL',
                'name' => 'Lengpui Airport',
                'iata_code_name' => 'AJL - Lengpui Airport',
            ],
            [
                'iata_code' => 'IXI',
                'name' => 'Lilabari North Lakhimpur Airport',
                'iata_code_name' => 'IXI - Lilabari North Lakhimpur Airport',
            ],
            [
                'iata_code' => 'DIB',
                'name' => 'Dibrugarh Airport',
                'iata_code_name' => 'DIB - Dibrugarh Airport',
            ],
            [
                'iata_code' => 'DMU',
                'name' => 'Dimapur Airport',
                'iata_code_name' => 'DMU - Dimapur Airport',
            ],
            [
                'iata_code' => 'MZU',
                'name' => 'Muzaffarpur Airport',
                'iata_code_name' => 'MZU - Muzaffarpur Airport',
            ],
            [
                'iata_code' => 'PAT',
                'name' => 'Jay Prakash Narayan Airport',
                'iata_code_name' => 'PAT - Jay Prakash Narayan Airport',
            ],
            [
                'iata_code' => 'IXR',
                'name' => 'Birsa Munda Airport',
                'iata_code_name' => 'IXR - Birsa Munda Airport',
            ],
            [
                'iata_code' => 'RRK',
                'name' => 'Rourkela Airport',
                'iata_code_name' => 'RRK - Rourkela Airport',
            ],
            [
                'iata_code' => 'TEZ',
                'name' => 'Tezpur Airport',
                'iata_code_name' => 'TEZ - Tezpur Airport',
            ],
            [
                'iata_code' => 'VTZ',
                'name' => 'Visakhapatnam Airport',
                'iata_code_name' => 'VTZ - Visakhapatnam Airport',
            ],
            [
                'iata_code' => 'ZER',
                'name' => 'Ziro Airport',
                'iata_code_name' => 'ZER - Ziro Airport',
            ],
            [
                'iata_code' => 'BZL',
                'name' => 'Barisal Airport',
                'iata_code_name' => 'BZL - Barisal Airport',
            ],
            [
                'iata_code' => 'CXB',
                'name' => 'Cox\'s Bazar Airport',
                'iata_code_name' => 'CXB - Cox\'s Bazar Airport',
            ],
            [
                'iata_code' => 'CGP',
                'name' => 'Shah Amanat International Airport',
                'iata_code_name' => 'CGP - Shah Amanat International Airport',
            ],
            [
                'iata_code' => 'DAC',
                'name' => 'Hazrat Shahjalal International Airport',
                'iata_code_name' => 'DAC - Hazrat Shahjalal International Airport',
            ],
            [
                'iata_code' => 'IRD',
                'name' => 'Ishurdi Airport',
                'iata_code_name' => 'IRD - Ishurdi Airport',
            ],
            [
                'iata_code' => 'JSR',
                'name' => 'Jessore Airport',
                'iata_code_name' => 'JSR - Jessore Airport',
            ],
            [
                'iata_code' => 'RJH',
                'name' => 'Shah Mokhdum Airport',
                'iata_code_name' => 'RJH - Shah Mokhdum Airport',
            ],
            [
                'iata_code' => 'SPD',
                'name' => 'Saidpur Airport',
                'iata_code_name' => 'SPD - Saidpur Airport',
            ],
            [
                'iata_code' => 'ZYL',
                'name' => 'Osmany International Airport',
                'iata_code_name' => 'ZYL - Osmany International Airport',
            ],
            [
                'iata_code' => 'HKG',
                'name' => 'Hong Kong International Airport',
                'iata_code_name' => 'HKG - Hong Kong International Airport',
            ],
            [
                'iata_code' => 'AGR',
                'name' => 'Agra Airport / Agra Air Force Station',
                'iata_code_name' => 'AGR - Agra Airport / Agra Air Force Station',
            ],
            [
                'iata_code' => 'IXD',
                'name' => 'Prayagraj Airport',
                'iata_code_name' => 'IXD - Prayagraj Airport',
            ],
            [
                'iata_code' => 'ATQ',
                'name' => 'Sri Guru Ram Dass Jee International Airport',
                'iata_code_name' => 'ATQ - Sri Guru Ram Dass Jee International Airport',
            ],
            [
                'iata_code' => 'BKB',
                'name' => 'Nal Airport',
                'iata_code_name' => 'BKB - Nal Airport',
            ],
            [
                'iata_code' => 'KUU',
                'name' => 'Kullu Manali Airport',
                'iata_code_name' => 'KUU - Kullu Manali Airport',
            ],
            [
                'iata_code' => 'BUP',
                'name' => 'Bhatinda Air Force Station',
                'iata_code_name' => 'BUP - Bhatinda Air Force Station',
            ],
            [
                'iata_code' => 'BEK',
                'name' => 'Bareilly Air Force Station',
                'iata_code_name' => 'BEK - Bareilly Air Force Station',
            ],
            [
                'iata_code' => 'IXC',
                'name' => 'Chandigarh International Airport',
                'iata_code_name' => 'IXC - Chandigarh International Airport',
            ],
            [
                'iata_code' => 'KNU',
                'name' => 'Kanpur Airport',
                'iata_code_name' => 'KNU - Kanpur Airport',
            ],
            [
                'iata_code' => 'DED',
                'name' => 'Dehradun Jolly Grant Airport',
                'iata_code_name' => 'DED - Dehradun Jolly Grant Airport',
            ],
            [
                'iata_code' => 'DEL',
                'name' => 'Indira Gandhi International Airport',
                'iata_code_name' => 'DEL - Indira Gandhi International Airport',
            ],
            [
                'iata_code' => 'DHM',
                'name' => 'Kangra Airport',
                'iata_code_name' => 'DHM - Kangra Airport',
            ],
            [
                'iata_code' => 'GWL',
                'name' => 'Gwalior Airport',
                'iata_code_name' => 'GWL - Gwalior Airport',
            ],
            [
                'iata_code' => 'HSS',
                'name' => 'Hisar Airport',
                'iata_code_name' => 'HSS - Hisar Airport',
            ],
            [
                'iata_code' => 'JDH',
                'name' => 'Jodhpur Airport',
                'iata_code_name' => 'JDH - Jodhpur Airport',
            ],
            [
                'iata_code' => 'JAI',
                'name' => 'Jaipur International Airport',
                'iata_code_name' => 'JAI - Jaipur International Airport',
            ],
            [
                'iata_code' => 'JSA',
                'name' => 'Jaisalmer Airport',
                'iata_code_name' => 'JSA - Jaisalmer Airport',
            ],
            [
                'iata_code' => 'IXJ',
                'name' => 'Jammu Airport',
                'iata_code_name' => 'IXJ - Jammu Airport',
            ],
            [
                'iata_code' => 'KQH',
                'name' => 'Kishangarh Airport Ajmer',
                'iata_code_name' => 'KQH - Kishangarh Airport Ajmer',
            ],
            [
                'iata_code' => 'KTU',
                'name' => 'Kota Airport',
                'iata_code_name' => 'KTU - Kota Airport',
            ],
            [
                'iata_code' => 'LUH',
                'name' => 'Ludhiana Airport',
                'iata_code_name' => 'LUH - Ludhiana Airport',
            ],
            [
                'iata_code' => 'IXL',
                'name' => 'Leh Kushok Bakula Rimpochee Airport',
                'iata_code_name' => 'IXL - Leh Kushok Bakula Rimpochee Airport',
            ],
            [
                'iata_code' => 'LKO',
                'name' => 'Chaudhary Charan Singh International Airport',
                'iata_code_name' => 'LKO - Chaudhary Charan Singh International Airport',
            ],
            [
                'iata_code' => 'MZS',
                'name' => 'Moradabad Airport',
                'iata_code_name' => 'MZS - Moradabad Airport',
            ],
            [
                'iata_code' => 'IXP',
                'name' => 'Pathankot Airport',
                'iata_code_name' => 'IXP - Pathankot Airport',
            ],
            [
                'iata_code' => 'PGH',
                'name' => 'Pantnagar Airport',
                'iata_code_name' => 'PGH - Pantnagar Airport',
            ],
            [
                'iata_code' => 'SXR',
                'name' => 'Sheikh ul Alam International Airport',
                'iata_code_name' => 'SXR - Sheikh ul Alam International Airport',
            ],
            [
                'iata_code' => 'LPQ',
                'name' => 'Luang Phabang International Airport',
                'iata_code_name' => 'LPQ - Luang Phabang International Airport',
            ],
            [
                'iata_code' => 'PKZ',
                'name' => 'Pakse International Airport',
                'iata_code_name' => 'PKZ - Pakse International Airport',
            ],
            [
                'iata_code' => 'ZVK',
                'name' => 'Savannakhet Airport',
                'iata_code_name' => 'ZVK - Savannakhet Airport',
            ],
            [
                'iata_code' => 'NEU',
                'name' => 'Sam Neua Airport',
                'iata_code_name' => 'NEU - Sam Neua Airport',
            ],
            [
                'iata_code' => 'VTE',
                'name' => 'Wattay International Airport',
                'iata_code_name' => 'VTE - Wattay International Airport',
            ],
            [
                'iata_code' => 'VMI',
                'name' => 'Aeropuerto Nacional Doctor Juan Plate',
                'iata_code_name' => 'VMI - Aeropuerto Nacional Doctor Juan Plate',
            ],
            [
                'iata_code' => 'MFM',
                'name' => 'Macau International Airport',
                'iata_code_name' => 'MFM - Macau International Airport',
            ],
            [
                'iata_code' => 'BWA',
                'name' => 'Gautam Buddha International Airport',
                'iata_code_name' => 'BWA - Gautam Buddha International Airport',
            ],
            [
                'iata_code' => 'JKR',
                'name' => 'Janakpur Airport',
                'iata_code_name' => 'JKR - Janakpur Airport',
            ],
            [
                'iata_code' => 'KTM',
                'name' => 'Tribhuvan International Airport',
                'iata_code_name' => 'KTM - Tribhuvan International Airport',
            ],
            [
                'iata_code' => 'KEP',
                'name' => 'Nepalgunj Airport',
                'iata_code_name' => 'KEP - Nepalgunj Airport',
            ],
            [
                'iata_code' => 'PKR',
                'name' => 'Pokhara Airport',
                'iata_code_name' => 'PKR - Pokhara Airport',
            ],
            [
                'iata_code' => 'TPJ',
                'name' => 'Taplejung Airport',
                'iata_code_name' => 'TPJ - Taplejung Airport',
            ],
            [
                'iata_code' => 'BIR',
                'name' => 'Biratnagar Airport',
                'iata_code_name' => 'BIR - Biratnagar Airport',
            ],
            [
                'iata_code' => 'AGX',
                'name' => 'Agatti Airport',
                'iata_code_name' => 'AGX - Agatti Airport',
            ],
            [
                'iata_code' => 'BEP',
                'name' => 'Bellary Airport',
                'iata_code_name' => 'BEP - Bellary Airport',
            ],
            [
                'iata_code' => 'BLR',
                'name' => 'Kempegowda International Airport',
                'iata_code_name' => 'BLR - Kempegowda International Airport',
            ],
            [
                'iata_code' => 'IXX',
                'name' => 'Bidar Airport / Bidar Air Force Station',
                'iata_code_name' => 'IXX - Bidar Airport / Bidar Air Force Station',
            ],
            [
                'iata_code' => 'VGA',
                'name' => 'Vijayawada Airport',
                'iata_code_name' => 'VGA - Vijayawada Airport',
            ],
            [
                'iata_code' => 'CJB',
                'name' => 'Coimbatore International Airport',
                'iata_code_name' => 'CJB - Coimbatore International Airport',
            ],
            [
                'iata_code' => 'COK',
                'name' => 'Cochin International Airport',
                'iata_code_name' => 'COK - Cochin International Airport',
            ],
            [
                'iata_code' => 'CCJ',
                'name' => 'Calicut International Airport',
                'iata_code_name' => 'CCJ - Calicut International Airport',
            ],
            [
                'iata_code' => 'CDP',
                'name' => 'Kadapa Airport',
                'iata_code_name' => 'CDP - Kadapa Airport',
            ],
            [
                'iata_code' => 'CBD',
                'name' => 'Car Nicobar Air Force Base',
                'iata_code_name' => 'CBD - Car Nicobar Air Force Base',
            ],
            [
                'iata_code' => 'GOX',
                'name' => 'Manohar International Airport',
                'iata_code_name' => 'GOX - Manohar International Airport',
            ],
            [
                'iata_code' => 'GOI',
                'name' => 'Dabolim Airport',
                'iata_code_name' => 'GOI - Dabolim Airport',
            ],
            [
                'iata_code' => 'HYD',
                'name' => 'Rajiv Gandhi International Airport',
                'iata_code_name' => 'HYD - Rajiv Gandhi International Airport',
            ],
            [
                'iata_code' => 'BPM',
                'name' => 'Begumpet Airport',
                'iata_code_name' => 'BPM - Begumpet Airport',
            ],
            [
                'iata_code' => 'CNN',
                'name' => 'Kannur International Airport',
                'iata_code_name' => 'CNN - Kannur International Airport',
            ],
            [
                'iata_code' => 'KJB',
                'name' => 'Kurnool Airport',
                'iata_code_name' => 'KJB - Kurnool Airport',
            ],
            [
                'iata_code' => 'IXM',
                'name' => 'Madurai Airport',
                'iata_code_name' => 'IXM - Madurai Airport',
            ],
            [
                'iata_code' => 'IXE',
                'name' => 'Mangalore International Airport',
                'iata_code_name' => 'IXE - Mangalore International Airport',
            ],
            [
                'iata_code' => 'MAA',
                'name' => 'Chennai International Airport',
                'iata_code_name' => 'MAA - Chennai International Airport',
            ],
            [
                'iata_code' => 'IXZ',
                'name' => 'Veer Savarkar International Airport / INS Utkrosh',
                'iata_code_name' => 'IXZ - Veer Savarkar International Airport / INS Utkrosh',
            ],
            [
                'iata_code' => 'PNY',
                'name' => 'Pondicherry Airport',
                'iata_code_name' => 'PNY - Pondicherry Airport',
            ],
            [
                'iata_code' => 'PUT',
                'name' => 'Sri Sathya Sai Airport',
                'iata_code_name' => 'PUT - Sri Sathya Sai Airport',
            ],
            [
                'iata_code' => 'RJA',
                'name' => 'Rajahmundry Airport',
                'iata_code_name' => 'RJA - Rajahmundry Airport',
            ],
            [
                'iata_code' => 'SXV',
                'name' => 'Salem Airport',
                'iata_code_name' => 'SXV - Salem Airport',
            ],
            [
                'iata_code' => 'TRZ',
                'name' => 'Tiruchirappalli International Airport',
                'iata_code_name' => 'TRZ - Tiruchirappalli International Airport',
            ],
            [
                'iata_code' => 'TRV',
                'name' => 'Thiruvananthapuram International Airport',
                'iata_code_name' => 'TRV - Thiruvananthapuram International Airport',
            ],
            [
                'iata_code' => 'GLU',
                'name' => 'Gelephu Airport',
                'iata_code_name' => 'GLU - Gelephu Airport',
            ],
            [
                'iata_code' => 'PBH',
                'name' => 'Paro International Airport',
                'iata_code_name' => 'PBH - Paro International Airport',
            ],
            [
                'iata_code' => 'NMF',
                'name' => 'Maafaru International Airport',
                'iata_code_name' => 'NMF - Maafaru International Airport',
            ],
            [
                'iata_code' => 'GAN',
                'name' => 'Gan International Airport',
                'iata_code_name' => 'GAN - Gan International Airport',
            ],
            [
                'iata_code' => 'HAQ',
                'name' => 'Hanimaadhoo Airport',
                'iata_code_name' => 'HAQ - Hanimaadhoo Airport',
            ],
            [
                'iata_code' => 'KDO',
                'name' => 'Kadhdhoo Airport',
                'iata_code_name' => 'KDO - Kadhdhoo Airport',
            ],
            [
                'iata_code' => 'MLE',
                'name' => 'Mal茅 International Airport',
                'iata_code_name' => 'MLE - Mal茅 International Airport',
            ],
            [
                'iata_code' => 'KDM',
                'name' => 'Kaadedhdhoo Airport',
                'iata_code_name' => 'KDM - Kaadedhdhoo Airport',
            ],
            [
                'iata_code' => 'VAM',
                'name' => 'Villa International Airport Maamigili',
                'iata_code_name' => 'VAM - Villa International Airport Maamigili',
            ],
            [
                'iata_code' => 'DMK',
                'name' => 'Don Mueang International Airport',
                'iata_code_name' => 'DMK - Don Mueang International Airport',
            ],
            [
                'iata_code' => 'KDT',
                'name' => 'Kamphaeng Saen Airport',
                'iata_code_name' => 'KDT - Kamphaeng Saen Airport',
            ],
            [
                'iata_code' => 'KKM',
                'name' => 'Khok Kathiam Airport',
                'iata_code_name' => 'KKM - Khok Kathiam Airport',
            ],
            [
                'iata_code' => 'TDX',
                'name' => 'Trat Airport',
                'iata_code_name' => 'TDX - Trat Airport',
            ],
            [
                'iata_code' => 'BKK',
                'name' => 'Suvarnabhumi Airport',
                'iata_code_name' => 'BKK - Suvarnabhumi Airport',
            ],
            [
                'iata_code' => 'UTP',
                'name' => 'U-Tapao International Airport',
                'iata_code_name' => 'UTP - U-Tapao International Airport',
            ],
            [
                'iata_code' => 'CNX',
                'name' => 'Chiang Mai International Airport',
                'iata_code_name' => 'CNX - Chiang Mai International Airport',
            ],
            [
                'iata_code' => 'HGN',
                'name' => 'Mae Hong Son Airport',
                'iata_code_name' => 'HGN - Mae Hong Son Airport',
            ],
            [
                'iata_code' => 'LPT',
                'name' => 'Lampang Airport',
                'iata_code_name' => 'LPT - Lampang Airport',
            ],
            [
                'iata_code' => 'NNT',
                'name' => 'Nan Airport',
                'iata_code_name' => 'NNT - Nan Airport',
            ],
            [
                'iata_code' => 'PRH',
                'name' => 'Phrae Airport',
                'iata_code_name' => 'PRH - Phrae Airport',
            ],
            [
                'iata_code' => 'CEI',
                'name' => 'Mae Fah Luang - Chiang Rai International Airport',
                'iata_code_name' => 'CEI - Mae Fah Luang - Chiang Rai International Airport',
            ],
            [
                'iata_code' => 'PHY',
                'name' => 'Phetchabun Airport',
                'iata_code_name' => 'PHY - Phetchabun Airport',
            ],
            [
                'iata_code' => 'HHQ',
                'name' => 'Hua Hin Airport',
                'iata_code_name' => 'HHQ - Hua Hin Airport',
            ],
            [
                'iata_code' => 'TKH',
                'name' => 'Takhli Airport',
                'iata_code_name' => 'TKH - Takhli Airport',
            ],
            [
                'iata_code' => 'MAQ',
                'name' => 'Mae Sot Airport',
                'iata_code_name' => 'MAQ - Mae Sot Airport',
            ],
            [
                'iata_code' => 'THS',
                'name' => 'Sukhothai Airport',
                'iata_code_name' => 'THS - Sukhothai Airport',
            ],
            [
                'iata_code' => 'PHS',
                'name' => 'Phitsanulok Airport',
                'iata_code_name' => 'PHS - Phitsanulok Airport',
            ],
            [
                'iata_code' => 'TKT',
                'name' => 'Tak Airport',
                'iata_code_name' => 'TKT - Tak Airport',
            ],
            [
                'iata_code' => 'URT',
                'name' => 'Surat Thani Airport',
                'iata_code_name' => 'URT - Surat Thani Airport',
            ],
            [
                'iata_code' => 'NAW',
                'name' => 'Narathiwat Airport',
                'iata_code_name' => 'NAW - Narathiwat Airport',
            ],
            [
                'iata_code' => 'CJM',
                'name' => 'Chumphon Airport',
                'iata_code_name' => 'CJM - Chumphon Airport',
            ],
            [
                'iata_code' => 'NST',
                'name' => 'Nakhon Si Thammarat Airport',
                'iata_code_name' => 'NST - Nakhon Si Thammarat Airport',
            ],
            [
                'iata_code' => 'KBV',
                'name' => 'Krabi Airport',
                'iata_code_name' => 'KBV - Krabi Airport',
            ],
            [
                'iata_code' => 'SGZ',
                'name' => 'Songkhla Airport',
                'iata_code_name' => 'SGZ - Songkhla Airport',
            ],
            [
                'iata_code' => 'PAN',
                'name' => 'Pattani Airport',
                'iata_code_name' => 'PAN - Pattani Airport',
            ],
            [
                'iata_code' => 'USM',
                'name' => 'Samui Airport',
                'iata_code_name' => 'USM - Samui Airport',
            ],
            [
                'iata_code' => 'HKT',
                'name' => 'Phuket International Airport',
                'iata_code_name' => 'HKT - Phuket International Airport',
            ],
            [
                'iata_code' => 'UNN',
                'name' => 'Ranong Airport',
                'iata_code_name' => 'UNN - Ranong Airport',
            ],
            [
                'iata_code' => 'HDY',
                'name' => 'Hat Yai International Airport',
                'iata_code_name' => 'HDY - Hat Yai International Airport',
            ],
            [
                'iata_code' => 'TST',
                'name' => 'Trang Airport',
                'iata_code_name' => 'TST - Trang Airport',
            ],
            [
                'iata_code' => 'UTH',
                'name' => 'Udon Thani Airport',
                'iata_code_name' => 'UTH - Udon Thani Airport',
            ],
            [
                'iata_code' => 'SNO',
                'name' => 'Sakon Nakhon Airport',
                'iata_code_name' => 'SNO - Sakon Nakhon Airport',
            ],
            [
                'iata_code' => 'PXR',
                'name' => 'Surin Airport',
                'iata_code_name' => 'PXR - Surin Airport',
            ],
            [
                'iata_code' => 'KKC',
                'name' => 'Khon Kaen Airport',
                'iata_code_name' => 'KKC - Khon Kaen Airport',
            ],
            [
                'iata_code' => 'LOE',
                'name' => 'Loei Airport',
                'iata_code_name' => 'LOE - Loei Airport',
            ],
            [
                'iata_code' => 'BFV',
                'name' => 'Buri Ram Airport',
                'iata_code_name' => 'BFV - Buri Ram Airport',
            ],
            [
                'iata_code' => 'NAK',
                'name' => 'Nakhon Ratchasima Airport',
                'iata_code_name' => 'NAK - Nakhon Ratchasima Airport',
            ],
            [
                'iata_code' => 'UBP',
                'name' => 'Ubon Ratchathani Airport',
                'iata_code_name' => 'UBP - Ubon Ratchathani Airport',
            ],
            [
                'iata_code' => 'ROI',
                'name' => 'Roi Et Airport',
                'iata_code_name' => 'ROI - Roi Et Airport',
            ],
            [
                'iata_code' => 'KOP',
                'name' => 'Nakhon Phanom Airport',
                'iata_code_name' => 'KOP - Nakhon Phanom Airport',
            ],
            [
                'iata_code' => 'BMV',
                'name' => 'Buon Ma Thuot Airport',
                'iata_code_name' => 'BMV - Buon Ma Thuot Airport',
            ],
            [
                'iata_code' => 'HPH',
                'name' => 'Cat Bi International Airport',
                'iata_code_name' => 'HPH - Cat Bi International Airport',
            ],
            [
                'iata_code' => 'CAH',
                'name' => 'C脿 Mau Airport',
                'iata_code_name' => 'CAH - C脿 Mau Airport',
            ],
            [
                'iata_code' => 'CXR',
                'name' => 'Cam Ranh International Airport / Cam Ranh Air Base',
                'iata_code_name' => 'CXR - Cam Ranh International Airport / Cam Ranh Air Base',
            ],
            [
                'iata_code' => 'VCS',
                'name' => 'Con Dao Airport',
                'iata_code_name' => 'VCS - Con Dao Airport',
            ],
            [
                'iata_code' => 'VCA',
                'name' => 'Can Tho International Airport',
                'iata_code_name' => 'VCA - Can Tho International Airport',
            ],
            [
                'iata_code' => 'DIN',
                'name' => 'Dien Bien Phu Airport',
                'iata_code_name' => 'DIN - Dien Bien Phu Airport',
            ],
            [
                'iata_code' => 'VDH',
                'name' => 'Dong Hoi Airport',
                'iata_code_name' => 'VDH - Dong Hoi Airport',
            ],
            [
                'iata_code' => 'DLI',
                'name' => 'Lien Khuong Airport',
                'iata_code_name' => 'DLI - Lien Khuong Airport',
            ],
            [
                'iata_code' => 'DAD',
                'name' => 'Da Nang International Airport',
                'iata_code_name' => 'DAD - Da Nang International Airport',
            ],
            [
                'iata_code' => 'HAN',
                'name' => 'Noi Bai International Airport',
                'iata_code_name' => 'HAN - Noi Bai International Airport',
            ],
            [
                'iata_code' => 'VVPB',
                'name' => 'Phu Bai International Airport',
                'iata_code_name' => 'VVPB - Phu Bai International Airport',
            ],
            [
                'iata_code' => 'UIH',
                'name' => 'Phu Cat Airport',
                'iata_code_name' => 'UIH - Phu Cat Airport',
            ],
            [
                'iata_code' => 'PXU',
                'name' => 'Pleiku Airport',
                'iata_code_name' => 'PXU - Pleiku Airport',
            ],
            [
                'iata_code' => 'PQC',
                'name' => 'Phu Quoc International Airport',
                'iata_code_name' => 'PQC - Phu Quoc International Airport',
            ],
            [
                'iata_code' => 'VKG',
                'name' => 'Rach Gia Airport',
                'iata_code_name' => 'VKG - Rach Gia Airport',
            ],
            [
                'iata_code' => 'TBB',
                'name' => 'Dong Tac Airport',
                'iata_code_name' => 'TBB - Dong Tac Airport',
            ],
            [
                'iata_code' => 'SGN',
                'name' => 'Tan Son Nhat International Airport',
                'iata_code_name' => 'SGN - Tan Son Nhat International Airport',
            ],
            [
                'iata_code' => 'VDO',
                'name' => 'Van Don International Airport',
                'iata_code_name' => 'VDO - Van Don International Airport',
            ],
            [
                'iata_code' => 'VII',
                'name' => 'Vinh Airport',
                'iata_code_name' => 'VII - Vinh Airport',
            ],
            [
                'iata_code' => 'TVY',
                'name' => 'Dawei Airport',
                'iata_code_name' => 'TVY - Dawei Airport',
            ],
            [
                'iata_code' => 'KET',
                'name' => 'Kengtung Airport',
                'iata_code_name' => 'KET - Kengtung Airport',
            ],
            [
                'iata_code' => 'KYP',
                'name' => 'Kyaukpyu Airport',
                'iata_code_name' => 'KYP - Kyaukpyu Airport',
            ],
            [
                'iata_code' => 'KAW',
                'name' => 'Kawthoung Airport',
                'iata_code_name' => 'KAW - Kawthoung Airport',
            ],
            [
                'iata_code' => 'LIW',
                'name' => 'Loikaw Airport',
                'iata_code_name' => 'LIW - Loikaw Airport',
            ],
            [
                'iata_code' => 'LSH',
                'name' => 'Lashio Airport',
                'iata_code_name' => 'LSH - Lashio Airport',
            ],
            [
                'iata_code' => 'MDL',
                'name' => 'Mandalay International Airport',
                'iata_code_name' => 'MDL - Mandalay International Airport',
            ],
            [
                'iata_code' => 'MGZ',
                'name' => 'Myeik Airport',
                'iata_code_name' => 'MGZ - Myeik Airport',
            ],
            [
                'iata_code' => 'MYT',
                'name' => 'Myitkyina Airport',
                'iata_code_name' => 'MYT - Myitkyina Airport',
            ],
            [
                'iata_code' => 'MOE',
                'name' => 'Momeik Airport',
                'iata_code_name' => 'MOE - Momeik Airport',
            ],
            [
                'iata_code' => 'MOG',
                'name' => 'Mong Hsat Airport',
                'iata_code_name' => 'MOG - Mong Hsat Airport',
            ],
            [
                'iata_code' => 'NMS',
                'name' => 'Namsang Airport',
                'iata_code_name' => 'NMS - Namsang Airport',
            ],
            [
                'iata_code' => 'NYT',
                'name' => 'Nay Pyi Taw International Airport',
                'iata_code_name' => 'NYT - Nay Pyi Taw International Airport',
            ],
            [
                'iata_code' => 'PBU',
                'name' => 'Putao Airport',
                'iata_code_name' => 'PBU - Putao Airport',
            ],
            [
                'iata_code' => 'AKY',
                'name' => 'Sittwe Airport',
                'iata_code_name' => 'AKY - Sittwe Airport',
            ],
            [
                'iata_code' => 'SNW',
                'name' => 'Thandwe Airport',
                'iata_code_name' => 'SNW - Thandwe Airport',
            ],
            [
                'iata_code' => 'THL',
                'name' => 'Tachileik Airport',
                'iata_code_name' => 'THL - Tachileik Airport',
            ],
            [
                'iata_code' => 'RGN',
                'name' => 'Yangon International Airport',
                'iata_code_name' => 'RGN - Yangon International Airport',
            ],
            [
                'iata_code' => 'UPG',
                'name' => 'Hasanuddin International Airport',
                'iata_code_name' => 'UPG - Hasanuddin International Airport',
            ],
            [
                'iata_code' => 'BIK',
                'name' => 'Frans Kaisiepo Airport',
                'iata_code_name' => 'BIK - Frans Kaisiepo Airport',
            ],
            [
                'iata_code' => 'NBX',
                'name' => 'Douw Aturure Airport',
                'iata_code_name' => 'NBX - Douw Aturure Airport',
            ],
            [
                'iata_code' => 'ZRI',
                'name' => 'Stevanus Rumbewas Airport',
                'iata_code_name' => 'ZRI - Stevanus Rumbewas Airport',
            ],
            [
                'iata_code' => 'TIM',
                'name' => 'Mozes Kilangin Airport',
                'iata_code_name' => 'TIM - Mozes Kilangin Airport',
            ],
            [
                'iata_code' => 'DPS',
                'name' => 'Denpasar I Gusti Ngurah Rai International Airport',
                'iata_code_name' => 'DPS - Denpasar I Gusti Ngurah Rai International Airport',
            ],
            [
                'iata_code' => 'LOP',
                'name' => 'Lombok International Airport',
                'iata_code_name' => 'LOP - Lombok International Airport',
            ],
            [
                'iata_code' => 'TTE',
                'name' => 'Sultan Babullah Airport',
                'iata_code_name' => 'TTE - Sultan Babullah Airport',
            ],
            [
                'iata_code' => 'OTI',
                'name' => 'Pitu Airport',
                'iata_code_name' => 'OTI - Pitu Airport',
            ],
            [
                'iata_code' => 'TRT',
                'name' => 'Toraja Airport',
                'iata_code_name' => 'TRT - Toraja Airport',
            ],
            [
                'iata_code' => 'PLW',
                'name' => 'Mutiara - SIS Al-Jufrie Airport',
                'iata_code_name' => 'PLW - Mutiara - SIS Al-Jufrie Airport',
            ],
            [
                'iata_code' => 'PSJ',
                'name' => 'Kasiguncu Airport',
                'iata_code_name' => 'PSJ - Kasiguncu Airport',
            ],
            [
                'iata_code' => 'LUW',
                'name' => 'Syukuran Aminuddin Amir Airport',
                'iata_code_name' => 'LUW - Syukuran Aminuddin Amir Airport',
            ],
            [
                'iata_code' => 'PKY',
                'name' => 'Tjilik Riwut Airport',
                'iata_code_name' => 'PKY - Tjilik Riwut Airport',
            ],
            [
                'iata_code' => 'YIA',
                'name' => 'Yogyakarta International Airport',
                'iata_code_name' => 'YIA - Yogyakarta International Airport',
            ],
            [
                'iata_code' => 'CXP',
                'name' => 'Tunggul Wulung Airport',
                'iata_code_name' => 'CXP - Tunggul Wulung Airport',
            ],
            [
                'iata_code' => 'DJJ',
                'name' => 'Dortheys Hiyo Eluay International Airport',
                'iata_code_name' => 'DJJ - Dortheys Hiyo Eluay International Airport',
            ],
            [
                'iata_code' => 'OKL',
                'name' => 'Oksibil Airport',
                'iata_code_name' => 'OKL - Oksibil Airport',
            ],
            [
                'iata_code' => 'MKQ',
                'name' => 'Mopah International Airport',
                'iata_code_name' => 'MKQ - Mopah International Airport',
            ],
            [
                'iata_code' => 'TMH',
                'name' => 'Tanah Merah Airport',
                'iata_code_name' => 'TMH - Tanah Merah Airport',
            ],
            [
                'iata_code' => 'BPN',
                'name' => 'Sultan Aji Muhammad Sulaiman Sepinggan International Airport',
                'iata_code_name' => 'BPN - Sultan Aji Muhammad Sulaiman Sepinggan International Airport',
            ],
            [
                'iata_code' => 'TRK',
                'name' => 'Juwata International Airport / Suharnoko Harbani AFB',
                'iata_code_name' => 'TRK - Juwata International Airport / Suharnoko Harbani AFB',
            ],
            [
                'iata_code' => 'AAP',
                'name' => 'Aji Pangeran Tumenggung Pranoto International Airport',
                'iata_code_name' => 'AAP - Aji Pangeran Tumenggung Pranoto International Airport',
            ],
            [
                'iata_code' => 'NAH',
                'name' => 'Naha Airport',
                'iata_code_name' => 'NAH - Naha Airport',
            ],
            [
                'iata_code' => 'MDC',
                'name' => 'Sam Ratulangi Airport',
                'iata_code_name' => 'MDC - Sam Ratulangi Airport',
            ],
            [
                'iata_code' => 'TJG',
                'name' => 'Warukin Airport',
                'iata_code_name' => 'TJG - Warukin Airport',
            ],
            [
                'iata_code' => 'BDJ',
                'name' => 'Syamsudin Noor International Airport',
                'iata_code_name' => 'BDJ - Syamsudin Noor International Airport',
            ],
            [
                'iata_code' => 'LUV',
                'name' => 'Karel Sadsuitubun Airport',
                'iata_code_name' => 'LUV - Karel Sadsuitubun Airport',
            ],
            [
                'iata_code' => 'NAM',
                'name' => 'Namniwel Airport',
                'iata_code_name' => 'NAM - Namniwel Airport',
            ],
            [
                'iata_code' => 'AMQ',
                'name' => 'Pattimura International Airport',
                'iata_code_name' => 'AMQ - Pattimura International Airport',
            ],
            [
                'iata_code' => 'BEJ',
                'name' => 'Kalimarau Airport',
                'iata_code_name' => 'BEJ - Kalimarau Airport',
            ],
            [
                'iata_code' => 'MLG',
                'name' => 'Abdul Rachman Saleh Airport',
                'iata_code_name' => 'MLG - Abdul Rachman Saleh Airport',
            ],
            [
                'iata_code' => 'JOG',
                'name' => 'Adisutjipto Airport',
                'iata_code_name' => 'JOG - Adisutjipto Airport',
            ],
            [
                'iata_code' => 'SOC',
                'name' => 'Adisumarmo Airport',
                'iata_code_name' => 'SOC - Adisumarmo Airport',
            ],
            [
                'iata_code' => 'SUB',
                'name' => 'Juanda International Airport',
                'iata_code_name' => 'SUB - Juanda International Airport',
            ],
            [
                'iata_code' => 'SRG',
                'name' => 'Achmad Yani Airport',
                'iata_code_name' => 'SRG - Achmad Yani Airport',
            ],
            [
                'iata_code' => 'FKQ',
                'name' => 'Fakfak Airport',
                'iata_code_name' => 'FKQ - Fakfak Airport',
            ],
            [
                'iata_code' => 'KNG',
                'name' => 'Kaimana Airport',
                'iata_code_name' => 'KNG - Kaimana Airport',
            ],
            [
                'iata_code' => 'BXB',
                'name' => 'Babo Airport',
                'iata_code_name' => 'BXB - Babo Airport',
            ],
            [
                'iata_code' => 'MKW',
                'name' => 'Rendani Airport',
                'iata_code_name' => 'MKW - Rendani Airport',
            ],
            [
                'iata_code' => 'SOQ',
                'name' => 'Domine Eduard Osok Airport',
                'iata_code_name' => 'SOQ - Domine Eduard Osok Airport',
            ],
            [
                'iata_code' => 'WMX',
                'name' => 'Wamena Airport',
                'iata_code_name' => 'WMX - Wamena Airport',
            ],
            [
                'iata_code' => 'WNI',
                'name' => 'Matahora Airport',
                'iata_code_name' => 'WNI - Matahora Airport',
            ],
            [
                'iata_code' => 'KXB',
                'name' => 'Sangia Nibandera Airport',
                'iata_code_name' => 'KXB - Sangia Nibandera Airport',
            ],
            [
                'iata_code' => 'BTU',
                'name' => 'Bintulu Airport',
                'iata_code_name' => 'BTU - Bintulu Airport',
            ],
            [
                'iata_code' => 'KCH',
                'name' => 'Kuching International Airport',
                'iata_code_name' => 'KCH - Kuching International Airport',
            ],
            [
                'iata_code' => 'LMN',
                'name' => 'Limbang Airport',
                'iata_code_name' => 'LMN - Limbang Airport',
            ],
            [
                'iata_code' => 'MKM',
                'name' => 'Mukah Airport',
                'iata_code_name' => 'MKM - Mukah Airport',
            ],
            [
                'iata_code' => 'MUR',
                'name' => 'Marudi Airport',
                'iata_code_name' => 'MUR - Marudi Airport',
            ],
            [
                'iata_code' => 'MYY',
                'name' => 'Miri Airport',
                'iata_code_name' => 'MYY - Miri Airport',
            ],
            [
                'iata_code' => 'SBW',
                'name' => 'Sibu Airport',
                'iata_code_name' => 'SBW - Sibu Airport',
            ],
            [
                'iata_code' => 'BBN',
                'name' => 'Bario Airport',
                'iata_code_name' => 'BBN - Bario Airport',
            ],
            [
                'iata_code' => 'LDU',
                'name' => 'Lahad Datu Airport',
                'iata_code_name' => 'LDU - Lahad Datu Airport',
            ],
            [
                'iata_code' => 'BKI',
                'name' => 'Kota Kinabalu International Airport',
                'iata_code_name' => 'BKI - Kota Kinabalu International Airport',
            ],
            [
                'iata_code' => 'LBU',
                'name' => 'Labuan Airport',
                'iata_code_name' => 'LBU - Labuan Airport',
            ],
            [
                'iata_code' => 'SDK',
                'name' => 'Sandakan Airport',
                'iata_code_name' => 'SDK - Sandakan Airport',
            ],
            [
                'iata_code' => 'TWU',
                'name' => 'Tawau Airport',
                'iata_code_name' => 'TWU - Tawau Airport',
            ],
            [
                'iata_code' => 'MZV',
                'name' => 'Mulu Airport',
                'iata_code_name' => 'MZV - Mulu Airport',
            ],
            [
                'iata_code' => 'BWN',
                'name' => 'Brunei International Airport',
                'iata_code_name' => 'BWN - Brunei International Airport',
            ],
            [
                'iata_code' => 'PKU',
                'name' => 'Sultan Syarif Kasim II International Airport / Roesmin Nurjadin AFB',
                'iata_code_name' => 'PKU - Sultan Syarif Kasim II International Airport / Roesmin Nurjadin AFB',
            ],
            [
                'iata_code' => 'DUM',
                'name' => 'Pinang Kampai Airport',
                'iata_code_name' => 'DUM - Pinang Kampai Airport',
            ],
            [
                'iata_code' => 'RGT',
                'name' => 'Japura Airport',
                'iata_code_name' => 'RGT - Japura Airport',
            ],
            [
                'iata_code' => 'KJT',
                'name' => 'Kertajati International Airport',
                'iata_code_name' => 'KJT - Kertajati International Airport',
            ],
            [
                'iata_code' => 'BDO',
                'name' => 'Husein Sastranegara International Airport',
                'iata_code_name' => 'BDO - Husein Sastranegara International Airport',
            ],
            [
                'iata_code' => 'BTH',
                'name' => 'Hang Nadim International Airport',
                'iata_code_name' => 'BTH - Hang Nadim International Airport',
            ],
            [
                'iata_code' => 'HLP',
                'name' => 'Halim Perdanakusuma International Airport',
                'iata_code_name' => 'HLP - Halim Perdanakusuma International Airport',
            ],
            [
                'iata_code' => 'CGK',
                'name' => 'Soekarno-Hatta International Airport',
                'iata_code_name' => 'CGK - Soekarno-Hatta International Airport',
            ],
            [
                'iata_code' => 'TKG',
                'name' => 'Radin Inten II International Airport',
                'iata_code_name' => 'TKG - Radin Inten II International Airport',
            ],
            [
                'iata_code' => 'GNS',
                'name' => 'Binaka Airport',
                'iata_code_name' => 'GNS - Binaka Airport',
            ],
            [
                'iata_code' => 'AEG',
                'name' => 'Aek Godang Airport',
                'iata_code_name' => 'AEG - Aek Godang Airport',
            ],
            [
                'iata_code' => 'MES',
                'name' => 'Soewondo Air Force Base',
                'iata_code_name' => 'MES - Soewondo Air Force Base',
            ],
            [
                'iata_code' => 'KNO',
                'name' => 'Kualanamu International Airport',
                'iata_code_name' => 'KNO - Kualanamu International Airport',
            ],
            [
                'iata_code' => 'FLZ',
                'name' => 'Dr. Ferdinand Lumban Tobing Airport',
                'iata_code_name' => 'FLZ - Dr. Ferdinand Lumban Tobing Airport',
            ],
            [
                'iata_code' => 'LSR',
                'name' => 'Alas Leuser Airport',
                'iata_code_name' => 'LSR - Alas Leuser Airport',
            ],
            [
                'iata_code' => 'NPO',
                'name' => 'Nanga Pinoh Airport',
                'iata_code_name' => 'NPO - Nanga Pinoh Airport',
            ],
            [
                'iata_code' => 'KTG',
                'name' => 'Rahadi Osman Airport',
                'iata_code_name' => 'KTG - Rahadi Osman Airport',
            ],
            [
                'iata_code' => 'NTX',
                'name' => 'Ranai Airport',
                'iata_code_name' => 'NTX - Ranai Airport',
            ],
            [
                'iata_code' => 'PNK',
                'name' => 'Supadio Airport',
                'iata_code_name' => 'PNK - Supadio Airport',
            ],
            [
                'iata_code' => 'PSU',
                'name' => 'Pangsuma Airport',
                'iata_code_name' => 'PSU - Pangsuma Airport',
            ],
            [
                'iata_code' => 'SQG',
                'name' => 'Tebelian Airport',
                'iata_code_name' => 'SQG - Tebelian Airport',
            ],
            [
                'iata_code' => 'PGK',
                'name' => 'Depati Amir Airport',
                'iata_code_name' => 'PGK - Depati Amir Airport',
            ],
            [
                'iata_code' => 'BKS',
                'name' => 'Fatmawati Soekarno Airport',
                'iata_code_name' => 'BKS - Fatmawati Soekarno Airport',
            ],
            [
                'iata_code' => 'PLM',
                'name' => 'Sultan Mahmud Badaruddin II Airport',
                'iata_code_name' => 'PLM - Sultan Mahmud Badaruddin II Airport',
            ],
            [
                'iata_code' => 'PDO',
                'name' => 'Pendopo Airport',
                'iata_code_name' => 'PDO - Pendopo Airport',
            ],
            [
                'iata_code' => 'PDG',
                'name' => 'Minangkabau International Airport',
                'iata_code_name' => 'PDG - Minangkabau International Airport',
            ],
            [
                'iata_code' => 'MEQ',
                'name' => 'Cut Nyak Dhien Airport',
                'iata_code_name' => 'MEQ - Cut Nyak Dhien Airport',
            ],
            [
                'iata_code' => 'TXE',
                'name' => 'Rembele Airport',
                'iata_code_name' => 'TXE - Rembele Airport',
            ],
            [
                'iata_code' => 'LSX',
                'name' => 'Lhok Sukon Airport',
                'iata_code_name' => 'LSX - Lhok Sukon Airport',
            ],
            [
                'iata_code' => 'BTJ',
                'name' => 'Sultan Iskandar Muda International Airport',
                'iata_code_name' => 'BTJ - Sultan Iskandar Muda International Airport',
            ],
            [
                'iata_code' => 'TOD',
                'name' => 'Tioman Airport',
                'iata_code_name' => 'TOD - Tioman Airport',
            ],
            [
                'iata_code' => 'AOR',
                'name' => 'Sultan Abdul Halim Airport',
                'iata_code_name' => 'AOR - Sultan Abdul Halim Airport',
            ],
            [
                'iata_code' => 'BWH',
                'name' => 'RMAF Butterworth Air Base',
                'iata_code_name' => 'BWH - RMAF Butterworth Air Base',
            ],
            [
                'iata_code' => 'KBR',
                'name' => 'Sultan Ismail Petra Airport',
                'iata_code_name' => 'KBR - Sultan Ismail Petra Airport',
            ],
            [
                'iata_code' => 'KUA',
                'name' => 'Kuantan Airport',
                'iata_code_name' => 'KUA - Kuantan Airport',
            ],
            [
                'iata_code' => 'KTE',
                'name' => 'Kerteh Airport',
                'iata_code_name' => 'KTE - Kerteh Airport',
            ],
            [
                'iata_code' => 'IPH',
                'name' => 'Sultan Azlan Shah Airport',
                'iata_code_name' => 'IPH - Sultan Azlan Shah Airport',
            ],
            [
                'iata_code' => 'JHB',
                'name' => 'Senai International Airport',
                'iata_code_name' => 'JHB - Senai International Airport',
            ],
            [
                'iata_code' => 'KUL',
                'name' => 'Kuala Lumpur International Airport',
                'iata_code_name' => 'KUL - Kuala Lumpur International Airport',
            ],
            [
                'iata_code' => 'LGK',
                'name' => 'Langkawi International Airport',
                'iata_code_name' => 'LGK - Langkawi International Airport',
            ],
            [
                'iata_code' => 'MKZ',
                'name' => 'Malacca International Airport',
                'iata_code_name' => 'MKZ - Malacca International Airport',
            ],
            [
                'iata_code' => 'TGG',
                'name' => 'Sultan Mahmud Airport',
                'iata_code_name' => 'TGG - Sultan Mahmud Airport',
            ],
            [
                'iata_code' => 'PEN',
                'name' => 'Penang International Airport',
                'iata_code_name' => 'PEN - Penang International Airport',
            ],
            [
                'iata_code' => 'SZB',
                'name' => 'Sultan Abdul Aziz Shah International Airport',
                'iata_code_name' => 'SZB - Sultan Abdul Aziz Shah International Airport',
            ],
            [
                'iata_code' => 'UAI',
                'name' => 'Suai Airport',
                'iata_code_name' => 'UAI - Suai Airport',
            ],
            [
                'iata_code' => 'DIL',
                'name' => 'Presidente Nicolau Lobato International Airport',
                'iata_code_name' => 'DIL - Presidente Nicolau Lobato International Airport',
            ],
            [
                'iata_code' => 'BCH',
                'name' => 'Cakung Airport',
                'iata_code_name' => 'BCH - Cakung Airport',
            ],
            [
                'iata_code' => 'OEC',
                'name' => 'Rota Do S芒ndalo Oecusse Airport',
                'iata_code_name' => 'OEC - Rota Do S芒ndalo Oecusse Airport',
            ],
            [
                'iata_code' => 'QPG',
                'name' => 'Paya Lebar Air Base',
                'iata_code_name' => 'QPG - Paya Lebar Air Base',
            ],
            [
                'iata_code' => 'TGA',
                'name' => 'Tengah Air Base',
                'iata_code_name' => 'TGA - Tengah Air Base',
            ],
            [
                'iata_code' => 'XSP',
                'name' => 'Seletar Airport',
                'iata_code_name' => 'XSP - Seletar Airport',
            ],
            [
                'iata_code' => 'SIN',
                'name' => 'Singapore Changi Airport',
                'iata_code_name' => 'SIN - Singapore Changi Airport',
            ],
            [
                'iata_code' => 'ALH',
                'name' => 'Albany Airport',
                'iata_code_name' => 'ALH - Albany Airport',
            ],
            [
                'iata_code' => 'ARY',
                'name' => 'Ararat Airport',
                'iata_code_name' => 'ARY - Ararat Airport',
            ],
            [
                'iata_code' => 'ARM',
                'name' => 'Armidale Airport',
                'iata_code_name' => 'ARM - Armidale Airport',
            ],
            [
                'iata_code' => 'AYQ',
                'name' => 'Ayers Rock Connellan Airport',
                'iata_code_name' => 'AYQ - Ayers Rock Connellan Airport',
            ],
            [
                'iata_code' => 'BCI',
                'name' => 'Barcaldine Airport',
                'iata_code_name' => 'BCI - Barcaldine Airport',
            ],
            [
                'iata_code' => 'ASP',
                'name' => 'Alice Springs Airport',
                'iata_code_name' => 'ASP - Alice Springs Airport',
            ],
            [
                'iata_code' => 'BNE',
                'name' => 'Brisbane International Airport',
                'iata_code_name' => 'BNE - Brisbane International Airport',
            ],
            [
                'iata_code' => 'OOL',
                'name' => 'Gold Coast Airport',
                'iata_code_name' => 'OOL - Gold Coast Airport',
            ],
            [
                'iata_code' => 'BKQ',
                'name' => 'Blackall Airport',
                'iata_code_name' => 'BKQ - Blackall Airport',
            ],
            [
                'iata_code' => 'CNS',
                'name' => 'Cairns International Airport',
                'iata_code_name' => 'CNS - Cairns International Airport',
            ],
            [
                'iata_code' => 'CTL',
                'name' => 'Charleville Airport',
                'iata_code_name' => 'CTL - Charleville Airport',
            ],
            [
                'iata_code' => 'BVI',
                'name' => 'Birdsville Airport',
                'iata_code_name' => 'BVI - Birdsville Airport',
            ],
            [
                'iata_code' => 'BHQ',
                'name' => 'Broken Hill Airport',
                'iata_code_name' => 'BHQ - Broken Hill Airport',
            ],
            [
                'iata_code' => 'HTI',
                'name' => 'Hamilton Island Airport',
                'iata_code_name' => 'HTI - Hamilton Island Airport',
            ],
            [
                'iata_code' => 'BEU',
                'name' => 'Bedourie Airport',
                'iata_code_name' => 'BEU - Bedourie Airport',
            ],
            [
                'iata_code' => 'BRK',
                'name' => 'Bourke Airport',
                'iata_code_name' => 'BRK - Bourke Airport',
            ],
            [
                'iata_code' => 'BLN',
                'name' => 'Benalla Airport',
                'iata_code_name' => 'BLN - Benalla Airport',
            ],
            [
                'iata_code' => 'ISA',
                'name' => 'Mount Isa Airport',
                'iata_code_name' => 'ISA - Mount Isa Airport',
            ],
            [
                'iata_code' => 'MKY',
                'name' => 'Mackay Airport',
                'iata_code_name' => 'MKY - Mackay Airport',
            ],
            [
                'iata_code' => 'BNK',
                'name' => 'Ballina Byron Gateway Airport',
                'iata_code_name' => 'BNK - Ballina Byron Gateway Airport',
            ],
            [
                'iata_code' => 'BSJ',
                'name' => 'Bairnsdale Airport',
                'iata_code_name' => 'BSJ - Bairnsdale Airport',
            ],
            [
                'iata_code' => 'OKY',
                'name' => 'Oakey Army Aviation Centre',
                'iata_code_name' => 'OKY - Oakey Army Aviation Centre',
            ],
            [
                'iata_code' => 'BQL',
                'name' => 'Boulia Airport',
                'iata_code_name' => 'BQL - Boulia Airport',
            ],
            [
                'iata_code' => 'PPP',
                'name' => 'Proserpine Whitsunday Coast Airport',
                'iata_code_name' => 'PPP - Proserpine Whitsunday Coast Airport',
            ],
            [
                'iata_code' => 'ROK',
                'name' => 'Rockhampton Airport',
                'iata_code_name' => 'ROK - Rockhampton Airport',
            ],
            [
                'iata_code' => 'BME',
                'name' => 'Broome International Airport',
                'iata_code_name' => 'BME - Broome International Airport',
            ],
            [
                'iata_code' => 'BZD',
                'name' => 'Balranald Airport',
                'iata_code_name' => 'BZD - Balranald Airport',
            ],
            [
                'iata_code' => 'BWQ',
                'name' => 'Brewarrina Airport',
                'iata_code_name' => 'BWQ - Brewarrina Airport',
            ],
            [
                'iata_code' => 'MCY',
                'name' => 'Sunshine Coast Airport',
                'iata_code_name' => 'MCY - Sunshine Coast Airport',
            ],
            [
                'iata_code' => 'BHS',
                'name' => 'Bathurst Airport',
                'iata_code_name' => 'BHS - Bathurst Airport',
            ],
            [
                'iata_code' => 'BRT',
                'name' => 'Bathurst Island Airport',
                'iata_code_name' => 'BRT - Bathurst Island Airport',
            ],
            [
                'iata_code' => 'TSV',
                'name' => 'Townsville Airport / RAAF Base Townsville',
                'iata_code_name' => 'TSV - Townsville Airport / RAAF Base Townsville',
            ],
            [
                'iata_code' => 'BLT',
                'name' => 'Blackwater Airport',
                'iata_code_name' => 'BLT - Blackwater Airport',
            ],
            [
                'iata_code' => 'BDB',
                'name' => 'Bundaberg Airport',
                'iata_code_name' => 'BDB - Bundaberg Airport',
            ],
            [
                'iata_code' => 'WEI',
                'name' => 'Weipa Airport',
                'iata_code_name' => 'WEI - Weipa Airport',
            ],
            [
                'iata_code' => 'WTB',
                'name' => 'Toowoomba Wellcamp Airport',
                'iata_code_name' => 'WTB - Toowoomba Wellcamp Airport',
            ],
            [
                'iata_code' => 'CVQ',
                'name' => 'Carnarvon Airport',
                'iata_code_name' => 'CVQ - Carnarvon Airport',
            ],
            [
                'iata_code' => 'CAZ',
                'name' => 'Cobar Airport',
                'iata_code_name' => 'CAZ - Cobar Airport',
            ],
            [
                'iata_code' => 'COJ',
                'name' => 'Coonabarabran Airport',
                'iata_code_name' => 'COJ - Coonabarabran Airport',
            ],
            [
                'iata_code' => 'CPD',
                'name' => 'Coober Pedy Airport',
                'iata_code_name' => 'CPD - Coober Pedy Airport',
            ],
            [
                'iata_code' => 'CCL',
                'name' => 'Chinchilla Airport',
                'iata_code_name' => 'CCL - Chinchilla Airport',
            ],
            [
                'iata_code' => 'CNJ',
                'name' => 'Cloncurry Airport',
                'iata_code_name' => 'CNJ - Cloncurry Airport',
            ],
            [
                'iata_code' => 'CED',
                'name' => 'Ceduna Airport',
                'iata_code_name' => 'CED - Ceduna Airport',
            ],
            [
                'iata_code' => 'CVC',
                'name' => 'Cleve Airport',
                'iata_code_name' => 'CVC - Cleve Airport',
            ],
            [
                'iata_code' => 'CFS',
                'name' => 'Coffs Harbour Airport',
                'iata_code_name' => 'CFS - Coffs Harbour Airport',
            ],
            [
                'iata_code' => 'DCN',
                'name' => 'RAAF Base Curtin',
                'iata_code_name' => 'DCN - RAAF Base Curtin',
            ],
            [
                'iata_code' => 'CTN',
                'name' => 'Cooktown Airport',
                'iata_code_name' => 'CTN - Cooktown Airport',
            ],
            [
                'iata_code' => 'CMQ',
                'name' => 'Clermont Airport',
                'iata_code_name' => 'CMQ - Clermont Airport',
            ],
            [
                'iata_code' => 'CMA',
                'name' => 'Cunnamulla Airport',
                'iata_code_name' => 'CMA - Cunnamulla Airport',
            ],
            [
                'iata_code' => 'CNB',
                'name' => 'Coonamble Airport',
                'iata_code_name' => 'CNB - Coonamble Airport',
            ],
            [
                'iata_code' => 'CUQ',
                'name' => 'Coen Airport',
                'iata_code_name' => 'CUQ - Coen Airport',
            ],
            [
                'iata_code' => 'OOM',
                'name' => 'Cooma Snowy Mountains Airport',
                'iata_code_name' => 'OOM - Cooma Snowy Mountains Airport',
            ],
            [
                'iata_code' => 'CWW',
                'name' => 'Corowa Airport',
                'iata_code_name' => 'CWW - Corowa Airport',
            ],
            [
                'iata_code' => 'CYG',
                'name' => 'Corryong Airport',
                'iata_code_name' => 'CYG - Corryong Airport',
            ],
            [
                'iata_code' => 'CMD',
                'name' => 'Cootamundra Airport',
                'iata_code_name' => 'CMD - Cootamundra Airport',
            ],
            [
                'iata_code' => 'CWT',
                'name' => 'Cowra Airport',
                'iata_code_name' => 'CWT - Cowra Airport',
            ],
            [
                'iata_code' => 'DRN',
                'name' => 'Dirranbandi Airport',
                'iata_code_name' => 'DRN - Dirranbandi Airport',
            ],
            [
                'iata_code' => 'DRB',
                'name' => 'Derby Airport',
                'iata_code_name' => 'DRB - Derby Airport',
            ],
            [
                'iata_code' => 'DNQ',
                'name' => 'Deniliquin Airport',
                'iata_code_name' => 'DNQ - Deniliquin Airport',
            ],
            [
                'iata_code' => 'DPO',
                'name' => 'Devonport Airport',
                'iata_code_name' => 'DPO - Devonport Airport',
            ],
            [
                'iata_code' => 'DYA',
                'name' => 'Dysart Airport',
                'iata_code_name' => 'DYA - Dysart Airport',
            ],
            [
                'iata_code' => 'ECH',
                'name' => 'Echuca Airport',
                'iata_code_name' => 'ECH - Echuca Airport',
            ],
            [
                'iata_code' => 'ELC',
                'name' => 'Elcho Island Airport',
                'iata_code_name' => 'ELC - Elcho Island Airport',
            ],
            [
                'iata_code' => 'EMD',
                'name' => 'Emerald Airport',
                'iata_code_name' => 'EMD - Emerald Airport',
            ],
            [
                'iata_code' => 'EPR',
                'name' => 'Esperance Airport',
                'iata_code_name' => 'EPR - Esperance Airport',
            ],
            [
                'iata_code' => 'WHB',
                'name' => 'Eliwana',
                'iata_code_name' => 'WHB - Eliwana',
            ],
            [
                'iata_code' => 'FRB',
                'name' => 'Forbes Airport',
                'iata_code_name' => 'FRB - Forbes Airport',
            ],
            [
                'iata_code' => 'FOS',
                'name' => 'Forrest Airport',
                'iata_code_name' => 'FOS - Forrest Airport',
            ],
            [
                'iata_code' => 'FIZ',
                'name' => 'Fitzroy Crossing Airport',
                'iata_code_name' => 'FIZ - Fitzroy Crossing Airport',
            ],
            [
                'iata_code' => 'GUH',
                'name' => 'Gunnedah Airport',
                'iata_code_name' => 'GUH - Gunnedah Airport',
            ],
            [
                'iata_code' => 'GET',
                'name' => 'Geraldton Airport',
                'iata_code_name' => 'GET - Geraldton Airport',
            ],
            [
                'iata_code' => 'GFN',
                'name' => 'Clarence Valley Regional Airport',
                'iata_code_name' => 'GFN - Clarence Valley Regional Airport',
            ],
            [
                'iata_code' => 'GLT',
                'name' => 'Gladstone Airport',
                'iata_code_name' => 'GLT - Gladstone Airport',
            ],
            [
                'iata_code' => 'GUL',
                'name' => 'Goulburn Airport',
                'iata_code_name' => 'GUL - Goulburn Airport',
            ],
            [
                'iata_code' => 'GLI',
                'name' => 'Glen Innes Airport',
                'iata_code_name' => 'GLI - Glen Innes Airport',
            ],
            [
                'iata_code' => 'GPN',
                'name' => 'Garden Point Airport',
                'iata_code_name' => 'GPN - Garden Point Airport',
            ],
            [
                'iata_code' => 'GTE',
                'name' => 'Groote Eylandt Airport',
                'iata_code_name' => 'GTE - Groote Eylandt Airport',
            ],
            [
                'iata_code' => 'GFF',
                'name' => 'Griffith Airport',
                'iata_code_name' => 'GFF - Griffith Airport',
            ],
            [
                'iata_code' => 'HXX',
                'name' => 'Hay Airport',
                'iata_code_name' => 'HXX - Hay Airport',
            ],
            [
                'iata_code' => 'HVB',
                'name' => 'Hervey Bay Airport',
                'iata_code_name' => 'HVB - Hervey Bay Airport',
            ],
            [
                'iata_code' => 'HID',
                'name' => 'Horn Island Airport',
                'iata_code_name' => 'HID - Horn Island Airport',
            ],
            [
                'iata_code' => 'HCQ',
                'name' => 'Halls Creek Airport',
                'iata_code_name' => 'HCQ - Halls Creek Airport',
            ],
            [
                'iata_code' => 'HLT',
                'name' => 'Hamilton Airport',
                'iata_code_name' => 'HLT - Hamilton Airport',
            ],
            [
                'iata_code' => 'MHU',
                'name' => 'Mount Hotham Airport',
                'iata_code_name' => 'MHU - Mount Hotham Airport',
            ],
            [
                'iata_code' => 'HTU',
                'name' => 'Hopetoun Airport',
                'iata_code_name' => 'HTU - Hopetoun Airport',
            ],
            [
                'iata_code' => 'HSM',
                'name' => 'Horsham Airport',
                'iata_code_name' => 'HSM - Horsham Airport',
            ],
            [
                'iata_code' => 'IVR',
                'name' => 'Inverell Airport',
                'iata_code_name' => 'IVR - Inverell Airport',
            ],
            [
                'iata_code' => 'KRA',
                'name' => 'Kerang Airport',
                'iata_code_name' => 'KRA - Kerang Airport',
            ],
            [
                'iata_code' => 'KNS',
                'name' => 'King Island Airport',
                'iata_code_name' => 'KNS - King Island Airport',
            ],
            [
                'iata_code' => 'KPS',
                'name' => 'Kempsey Airport',
                'iata_code_name' => 'KPS - Kempsey Airport',
            ],
            [
                'iata_code' => 'KWM',
                'name' => 'Kowanyama Airport',
                'iata_code_name' => 'KWM - Kowanyama Airport',
            ],
            [
                'iata_code' => 'KGY',
                'name' => 'Kingaroy Airport',
                'iata_code_name' => 'KGY - Kingaroy Airport',
            ],
            [
                'iata_code' => 'KGC',
                'name' => 'Kingscote Airport',
                'iata_code_name' => 'KGC - Kingscote Airport',
            ],
            [
                'iata_code' => 'LGH',
                'name' => 'Leigh Creek Airport',
                'iata_code_name' => 'LGH - Leigh Creek Airport',
            ],
            [
                'iata_code' => 'LNO',
                'name' => 'Leonora Airport',
                'iata_code_name' => 'LNO - Leonora Airport',
            ],
            [
                'iata_code' => 'IRG',
                'name' => 'Lockhart River Airport',
                'iata_code_name' => 'IRG - Lockhart River Airport',
            ],
            [
                'iata_code' => 'LSY',
                'name' => 'Lismore Airport',
                'iata_code_name' => 'LSY - Lismore Airport',
            ],
            [
                'iata_code' => 'LHG',
                'name' => 'Lightning Ridge Airport',
                'iata_code_name' => 'LHG - Lightning Ridge Airport',
            ],
            [
                'iata_code' => 'LRE',
                'name' => 'Longreach Airport',
                'iata_code_name' => 'LRE - Longreach Airport',
            ],
            [
                'iata_code' => 'LER',
                'name' => 'Leinster Airport',
                'iata_code_name' => 'LER - Leinster Airport',
            ],
            [
                'iata_code' => 'TGN',
                'name' => 'Latrobe Valley Airport',
                'iata_code_name' => 'TGN - Latrobe Valley Airport',
            ],
            [
                'iata_code' => 'AVV',
                'name' => 'Avalon Airport',
                'iata_code_name' => 'AVV - Avalon Airport',
            ],
            [
                'iata_code' => 'ABX',
                'name' => 'Albury Airport',
                'iata_code_name' => 'ABX - Albury Airport',
            ],
            [
                'iata_code' => 'MRG',
                'name' => 'Mareeba Airport',
                'iata_code_name' => 'MRG - Mareeba Airport',
            ],
            [
                'iata_code' => 'DGE',
                'name' => 'Mudgee Airport',
                'iata_code_name' => 'DGE - Mudgee Airport',
            ],
            [
                'iata_code' => 'MKR',
                'name' => 'Meekatharra Airport',
                'iata_code_name' => 'MKR - Meekatharra Airport',
            ],
            [
                'iata_code' => 'MEB',
                'name' => 'Melbourne Essendon Airport',
                'iata_code_name' => 'MEB - Melbourne Essendon Airport',
            ],
            [
                'iata_code' => 'MIM',
                'name' => 'Merimbula Airport',
                'iata_code_name' => 'MIM - Merimbula Airport',
            ],
            [
                'iata_code' => 'MNG',
                'name' => 'Maningrida Airport',
                'iata_code_name' => 'MNG - Maningrida Airport',
            ],
            [
                'iata_code' => 'HBA',
                'name' => 'Hobart International Airport',
                'iata_code_name' => 'HBA - Hobart International Airport',
            ],
            [
                'iata_code' => 'MQL',
                'name' => 'Mildura Airport',
                'iata_code_name' => 'MQL - Mildura Airport',
            ],
            [
                'iata_code' => 'LST',
                'name' => 'Launceston Airport',
                'iata_code_name' => 'LST - Launceston Airport',
            ],
            [
                'iata_code' => 'MBW',
                'name' => 'Melbourne Moorabbin Airport',
                'iata_code_name' => 'MBW - Melbourne Moorabbin Airport',
            ],
            [
                'iata_code' => 'MEL',
                'name' => 'Melbourne Airport',
                'iata_code_name' => 'MEL - Melbourne Airport',
            ],
            [
                'iata_code' => 'WME',
                'name' => 'Mount Keith Airport',
                'iata_code_name' => 'WME - Mount Keith Airport',
            ],
            [
                'iata_code' => 'MMG',
                'name' => 'Mount Magnet Airport',
                'iata_code_name' => 'MMG - Mount Magnet Airport',
            ],
            [
                'iata_code' => 'MRZ',
                'name' => 'Moree Airport',
                'iata_code_name' => 'MRZ - Moree Airport',
            ],
            [
                'iata_code' => 'MOV',
                'name' => 'Moranbah Airport',
                'iata_code_name' => 'MOV - Moranbah Airport',
            ],
            [
                'iata_code' => 'MYA',
                'name' => 'Moruya Airport',
                'iata_code_name' => 'MYA - Moruya Airport',
            ],
            [
                'iata_code' => 'MGB',
                'name' => 'Mount Gambier Airport',
                'iata_code_name' => 'MGB - Mount Gambier Airport',
            ],
            [
                'iata_code' => 'NRA',
                'name' => 'Narrandera Airport',
                'iata_code_name' => 'NRA - Narrandera Airport',
            ],
            [
                'iata_code' => 'NAA',
                'name' => 'Narrabri Airport',
                'iata_code_name' => 'NAA - Narrabri Airport',
            ],
            [
                'iata_code' => 'RPM',
                'name' => 'Ngukurr Airport',
                'iata_code_name' => 'RPM - Ngukurr Airport',
            ],
            [
                'iata_code' => 'QRM',
                'name' => 'Narromine Airport',
                'iata_code_name' => 'QRM - Narromine Airport',
            ],
            [
                'iata_code' => 'NTN',
                'name' => 'Normanton Airport',
                'iata_code_name' => 'NTN - Normanton Airport',
            ],
            [
                'iata_code' => 'ZNE',
                'name' => 'Newman Airport',
                'iata_code_name' => 'ZNE - Newman Airport',
            ],
            [
                'iata_code' => 'OAG',
                'name' => 'Orange Airport',
                'iata_code_name' => 'OAG - Orange Airport',
            ],
            [
                'iata_code' => 'ADL',
                'name' => 'Adelaide International Airport',
                'iata_code_name' => 'ADL - Adelaide International Airport',
            ],
            [
                'iata_code' => 'PUG',
                'name' => 'Port Augusta Airport',
                'iata_code_name' => 'PUG - Port Augusta Airport',
            ],
            [
                'iata_code' => 'PBO',
                'name' => 'Paraburdoo Airport',
                'iata_code_name' => 'PBO - Paraburdoo Airport',
            ],
            [
                'iata_code' => 'CCK',
                'name' => 'Cocos (Keeling) Islands Airport',
                'iata_code_name' => 'CCK - Cocos (Keeling) Islands Airport',
            ],
            [
                'iata_code' => 'DRW',
                'name' => 'Darwin International Airport / RAAF Darwin',
                'iata_code_name' => 'DRW - Darwin International Airport / RAAF Darwin',
            ],
            [
                'iata_code' => 'GOV',
                'name' => 'Gove Airport',
                'iata_code_name' => 'GOV - Gove Airport',
            ],
            [
                'iata_code' => 'PPI',
                'name' => 'Port Pirie Airport',
                'iata_code_name' => 'PPI - Port Pirie Airport',
            ],
            [
                'iata_code' => 'JAD',
                'name' => 'Perth Jandakot Airport',
                'iata_code_name' => 'JAD - Perth Jandakot Airport',
            ],
            [
                'iata_code' => 'KTA',
                'name' => 'Karratha Airport',
                'iata_code_name' => 'KTA - Karratha Airport',
            ],
            [
                'iata_code' => 'KGI',
                'name' => 'Kalgoorlie Boulder Airport',
                'iata_code_name' => 'KGI - Kalgoorlie Boulder Airport',
            ],
            [
                'iata_code' => 'PKE',
                'name' => 'Parkes Airport',
                'iata_code_name' => 'PKE - Parkes Airport',
            ],
            [
                'iata_code' => 'PKT',
                'name' => 'Port Keats Airport',
                'iata_code_name' => 'PKT - Port Keats Airport',
            ],
            [
                'iata_code' => 'KNX',
                'name' => 'East Kimberley Regional (Kununurra) Airport',
                'iata_code_name' => 'KNX - East Kimberley Regional (Kununurra) Airport',
            ],
            [
                'iata_code' => 'PLO',
                'name' => 'Port Lincoln Airport',
                'iata_code_name' => 'PLO - Port Lincoln Airport',
            ],
            [
                'iata_code' => 'LEA',
                'name' => 'Learmonth Airport',
                'iata_code_name' => 'LEA - Learmonth Airport',
            ],
            [
                'iata_code' => 'PQQ',
                'name' => 'Port Macquarie Airport',
                'iata_code_name' => 'PQQ - Port Macquarie Airport',
            ],
            [
                'iata_code' => 'PTJ',
                'name' => 'Portland Airport',
                'iata_code_name' => 'PTJ - Portland Airport',
            ],
            [
                'iata_code' => 'PHE',
                'name' => 'Port Hedland International Airport',
                'iata_code_name' => 'PHE - Port Hedland International Airport',
            ],
            [
                'iata_code' => 'PER',
                'name' => 'Perth International Airport',
                'iata_code_name' => 'PER - Perth International Airport',
            ],
            [
                'iata_code' => 'KTR',
                'name' => 'Tindal Airport',
                'iata_code_name' => 'KTR - Tindal Airport',
            ],
            [
                'iata_code' => 'XCH',
                'name' => 'Christmas Island Airport',
                'iata_code_name' => 'XCH - Christmas Island Airport',
            ],
            [
                'iata_code' => 'ULP',
                'name' => 'Quilpie Airport',
                'iata_code_name' => 'ULP - Quilpie Airport',
            ],
            [
                'iata_code' => 'RMK',
                'name' => 'Renmark Airport',
                'iata_code_name' => 'RMK - Renmark Airport',
            ],
            [
                'iata_code' => 'RMA',
                'name' => 'Roma Airport',
                'iata_code_name' => 'RMA - Roma Airport',
            ],
            [
                'iata_code' => 'BWU',
                'name' => 'Sydney Bankstown Airport',
                'iata_code_name' => 'BWU - Sydney Bankstown Airport',
            ],
            [
                'iata_code' => 'CBR',
                'name' => 'Canberra Airport',
                'iata_code_name' => 'CBR - Canberra Airport',
            ],
            [
                'iata_code' => 'CDU',
                'name' => 'Camden Airport',
                'iata_code_name' => 'CDU - Camden Airport',
            ],
            [
                'iata_code' => 'DBO',
                'name' => 'Dubbo City Regional Airport',
                'iata_code_name' => 'DBO - Dubbo City Regional Airport',
            ],
            [
                'iata_code' => 'MJK',
                'name' => 'Shark Bay Airport',
                'iata_code_name' => 'MJK - Shark Bay Airport',
            ],
            [
                'iata_code' => 'WOL',
                'name' => 'Shellharbour Airport',
                'iata_code_name' => 'WOL - Shellharbour Airport',
            ],
            [
                'iata_code' => 'SHT',
                'name' => 'Shepparton Airport',
                'iata_code_name' => 'SHT - Shepparton Airport',
            ],
            [
                'iata_code' => 'SIO',
                'name' => 'Smithton Airport',
                'iata_code_name' => 'SIO - Smithton Airport',
            ],
            [
                'iata_code' => 'SNB',
                'name' => 'Snake Bay Airport',
                'iata_code_name' => 'SNB - Snake Bay Airport',
            ],
            [
                'iata_code' => 'NLK',
                'name' => 'Norfolk Island International Airport',
                'iata_code_name' => 'NLK - Norfolk Island International Airport',
            ],
            [
                'iata_code' => 'NOA',
                'name' => 'Naval Air Station Nowra - HMAS Albatross',
                'iata_code_name' => 'NOA - Naval Air Station Nowra - HMAS Albatross',
            ],
            [
                'iata_code' => 'XRH',
                'name' => 'RAAF Base Richmond',
                'iata_code_name' => 'XRH - RAAF Base Richmond',
            ],
            [
                'iata_code' => 'SYD',
                'name' => 'Sydney Kingsford Smith International Airport',
                'iata_code_name' => 'SYD - Sydney Kingsford Smith International Airport',
            ],
            [
                'iata_code' => 'TMW',
                'name' => 'Tamworth Airport',
                'iata_code_name' => 'TMW - Tamworth Airport',
            ],
            [
                'iata_code' => 'WGA',
                'name' => 'Wagga Wagga Airport',
                'iata_code_name' => 'WGA - Wagga Wagga Airport',
            ],
            [
                'iata_code' => 'SWH',
                'name' => 'Swan Hill Airport',
                'iata_code_name' => 'SWH - Swan Hill Airport',
            ],
            [
                'iata_code' => 'SWC',
                'name' => 'Stawell Airport',
                'iata_code_name' => 'SWC - Stawell Airport',
            ],
            [
                'iata_code' => 'TEF',
                'name' => 'Telfer Airport',
                'iata_code_name' => 'TEF - Telfer Airport',
            ],
            [
                'iata_code' => 'TEM',
                'name' => 'Temora Airport',
                'iata_code_name' => 'TEM - Temora Airport',
            ],
            [
                'iata_code' => 'XTG',
                'name' => 'Thargomindah Airport',
                'iata_code_name' => 'XTG - Thargomindah Airport',
            ],
            [
                'iata_code' => 'TYB',
                'name' => 'Tibooburra Airport',
                'iata_code_name' => 'TYB - Tibooburra Airport',
            ],
            [
                'iata_code' => 'TUM',
                'name' => 'Tumut Aerodrome',
                'iata_code_name' => 'TUM - Tumut Aerodrome',
            ],
            [
                'iata_code' => 'THG',
                'name' => 'Thangool Airport',
                'iata_code_name' => 'THG - Thangool Airport',
            ],
            [
                'iata_code' => 'TCA',
                'name' => 'Tennant Creek Airport',
                'iata_code_name' => 'TCA - Tennant Creek Airport',
            ],
            [
                'iata_code' => 'TRO',
                'name' => 'Taree Airport',
                'iata_code_name' => 'TRO - Taree Airport',
            ],
            [
                'iata_code' => 'WNR',
                'name' => 'Windorah Airport',
                'iata_code_name' => 'WNR - Windorah Airport',
            ],
            [
                'iata_code' => 'WGT',
                'name' => 'Wangaratta Airport',
                'iata_code_name' => 'WGT - Wangaratta Airport',
            ],
            [
                'iata_code' => 'WYA',
                'name' => 'Whyalla Airport',
                'iata_code_name' => 'WYA - Whyalla Airport',
            ],
            [
                'iata_code' => 'WKB',
                'name' => 'Warracknabeal Airport',
                'iata_code_name' => 'WKB - Warracknabeal Airport',
            ],
            [
                'iata_code' => 'WGE',
                'name' => 'Walgett Airport',
                'iata_code_name' => 'WGE - Walgett Airport',
            ],
            [
                'iata_code' => 'NTL',
                'name' => 'Newcastle Airport',
                'iata_code_name' => 'NTL - Newcastle Airport',
            ],
            [
                'iata_code' => 'WUN',
                'name' => 'Wiluna Airport',
                'iata_code_name' => 'WUN - Wiluna Airport',
            ],
            [
                'iata_code' => 'SXE',
                'name' => 'West Sale Airport',
                'iata_code_name' => 'SXE - West Sale Airport',
            ],
            [
                'iata_code' => 'WIN',
                'name' => 'Winton Airport',
                'iata_code_name' => 'WIN - Winton Airport',
            ],
            [
                'iata_code' => 'WWY',
                'name' => 'West Wyalong Airport',
                'iata_code_name' => 'WWY - West Wyalong Airport',
            ],
            [
                'iata_code' => 'BWT',
                'name' => 'Wynyard Airport',
                'iata_code_name' => 'BWT - Wynyard Airport',
            ],
            [
                'iata_code' => 'NGA',
                'name' => 'Young Airport',
                'iata_code_name' => 'NGA - Young Airport',
            ],
            [
                'iata_code' => 'PEK',
                'name' => 'Beijing Capital International Airport',
                'iata_code_name' => 'PEK - Beijing Capital International Airport',
            ],
            [
                'iata_code' => 'PKX',
                'name' => 'Beijing Daxing International Airport',
                'iata_code_name' => 'PKX - Beijing Daxing International Airport',
            ],
            [
                'iata_code' => 'CDE',
                'name' => 'Chengde Puning Airport',
                'iata_code_name' => 'CDE - Chengde Puning Airport',
            ],
            [
                'iata_code' => 'CIF',
                'name' => 'Chifeng Yulong Airport',
                'iata_code_name' => 'CIF - Chifeng Yulong Airport',
            ],
            [
                'iata_code' => 'BPE',
                'name' => 'Qinhuangdao Beidaihe Airport',
                'iata_code_name' => 'BPE - Qinhuangdao Beidaihe Airport',
            ],
            [
                'iata_code' => 'DSN',
                'name' => 'Ordos Ejin Horo Airport',
                'iata_code_name' => 'DSN - Ordos Ejin Horo Airport',
            ],
            [
                'iata_code' => 'ERL',
                'name' => 'Erenhot Saiwusu International Airport',
                'iata_code_name' => 'ERL - Erenhot Saiwusu International Airport',
            ],
            [
                'iata_code' => 'YIE',
                'name' => 'Arxan Yi\'ershi Airport',
                'iata_code_name' => 'YIE - Arxan Yi\'ershi Airport',
            ],
            [
                'iata_code' => 'HDG',
                'name' => 'Handan Airport',
                'iata_code_name' => 'HDG - Handan Airport',
            ],
            [
                'iata_code' => 'HET',
                'name' => 'Hohhot Baita International Airport',
                'iata_code_name' => 'HET - Hohhot Baita International Airport',
            ],
            [
                'iata_code' => 'HUO',
                'name' => 'Holingol Huolinhe Airport',
                'iata_code_name' => 'HUO - Holingol Huolinhe Airport',
            ],
            [
                'iata_code' => 'HLD',
                'name' => 'Hulunbuir Hailar Airport',
                'iata_code_name' => 'HLD - Hulunbuir Hailar Airport',
            ],
            [
                'iata_code' => 'LFQ',
                'name' => 'Linfen Yaodu Airport',
                'iata_code_name' => 'LFQ - Linfen Yaodu Airport',
            ],
            [
                'iata_code' => 'LLV',
                'name' => 'L眉liang Dawu Airport',
                'iata_code_name' => 'LLV - L眉liang Dawu Airport',
            ],
            [
                'iata_code' => 'NZH',
                'name' => 'Manzhouli Xijiao Airport',
                'iata_code_name' => 'NZH - Manzhouli Xijiao Airport',
            ],
            [
                'iata_code' => 'BAV',
                'name' => 'Baotou Donghe Airport',
                'iata_code_name' => 'BAV - Baotou Donghe Airport',
            ],
            [
                'iata_code' => 'SJW',
                'name' => 'Shijiazhuang Zhengding International Airport',
                'iata_code_name' => 'SJW - Shijiazhuang Zhengding International Airport',
            ],
            [
                'iata_code' => 'TSN',
                'name' => 'Tianjin Binhai International Airport',
                'iata_code_name' => 'TSN - Tianjin Binhai International Airport',
            ],
            [
                'iata_code' => 'TGO',
                'name' => 'Tongliao Airport',
                'iata_code_name' => 'TGO - Tongliao Airport',
            ],
            [
                'iata_code' => 'UCB',
                'name' => 'Ulanqab Jining Airport',
                'iata_code_name' => 'UCB - Ulanqab Jining Airport',
            ],
            [
                'iata_code' => 'YCU',
                'name' => 'Yuncheng Zhangxiao Airport',
                'iata_code_name' => 'YCU - Yuncheng Zhangxiao Airport',
            ],
            [
                'iata_code' => 'TYN',
                'name' => 'Taiyuan Wusu International Airport',
                'iata_code_name' => 'TYN - Taiyuan Wusu International Airport',
            ],
            [
                'iata_code' => 'RLK',
                'name' => 'Bayannur Tianjitai Airport',
                'iata_code_name' => 'RLK - Bayannur Tianjitai Airport',
            ],
            [
                'iata_code' => 'ZQZ',
                'name' => 'Zhangjiakou Ningyuan Airport',
                'iata_code_name' => 'ZQZ - Zhangjiakou Ningyuan Airport',
            ],
            [
                'iata_code' => 'NZL',
                'name' => 'Zhalantun Genghis Khan Airport',
                'iata_code_name' => 'NZL - Zhalantun Genghis Khan Airport',
            ],
            [
                'iata_code' => 'BHY',
                'name' => 'Beihai Fucheng Airport',
                'iata_code_name' => 'BHY - Beihai Fucheng Airport',
            ],
            [
                'iata_code' => 'AEB',
                'name' => 'Baise (Bose) Bama Airport',
                'iata_code_name' => 'AEB - Baise (Bose) Bama Airport',
            ],
            [
                'iata_code' => 'CGD',
                'name' => 'Changde Taohuayuan Airport',
                'iata_code_name' => 'CGD - Changde Taohuayuan Airport',
            ],
            [
                'iata_code' => 'HJJ',
                'name' => 'Huaihua Zhijiang Airport',
                'iata_code_name' => 'HJJ - Huaihua Zhijiang Airport',
            ],
            [
                'iata_code' => 'HCZ',
                'name' => 'Chenzhou Beihu Airport',
                'iata_code_name' => 'HCZ - Chenzhou Beihu Airport',
            ],
            [
                'iata_code' => 'FUO',
                'name' => 'Foshan Shadi Airport',
                'iata_code_name' => 'FUO - Foshan Shadi Airport',
            ],
            [
                'iata_code' => 'CAN',
                'name' => 'Guangzhou Baiyun International Airport',
                'iata_code_name' => 'CAN - Guangzhou Baiyun International Airport',
            ],
            [
                'iata_code' => 'CSX',
                'name' => 'Changsha Huanghua International Airport',
                'iata_code_name' => 'CSX - Changsha Huanghua International Airport',
            ],
            [
                'iata_code' => 'HCJ',
                'name' => 'Hechi Jinchengjiang Airport',
                'iata_code_name' => 'HCJ - Hechi Jinchengjiang Airport',
            ],
            [
                'iata_code' => 'HUZ',
                'name' => 'Huizhou Pingtan Airport',
                'iata_code_name' => 'HUZ - Huizhou Pingtan Airport',
            ],
            [
                'iata_code' => 'KWL',
                'name' => 'Guilin Liangjiang International Airport',
                'iata_code_name' => 'KWL - Guilin Liangjiang International Airport',
            ],
            [
                'iata_code' => 'LLF',
                'name' => 'Yongzhou Lingling Airport',
                'iata_code_name' => 'LLF - Yongzhou Lingling Airport',
            ],
            [
                'iata_code' => 'NNG',
                'name' => 'Nanning Wuxu Airport',
                'iata_code_name' => 'NNG - Nanning Wuxu Airport',
            ],
            [
                'iata_code' => 'SWA',
                'name' => 'Jieyang Chaoshan International Airport',
                'iata_code_name' => 'SWA - Jieyang Chaoshan International Airport',
            ],
            [
                'iata_code' => 'ZUH',
                'name' => 'Zhuhai Jinwan Airport',
                'iata_code_name' => 'ZUH - Zhuhai Jinwan Airport',
            ],
            [
                'iata_code' => 'WGN',
                'name' => 'Shaoyang Wugang Airport',
                'iata_code_name' => 'WGN - Shaoyang Wugang Airport',
            ],
            [
                'iata_code' => 'SZX',
                'name' => 'Shenzhen Bao\'an International Airport',
                'iata_code_name' => 'SZX - Shenzhen Bao\'an International Airport',
            ],
            [
                'iata_code' => 'WUZ',
                'name' => 'Wuzhou Xijiang Airport',
                'iata_code_name' => 'WUZ - Wuzhou Xijiang Airport',
            ],
            [
                'iata_code' => 'YLX',
                'name' => 'Yulin Fumian Airport',
                'iata_code_name' => 'YLX - Yulin Fumian Airport',
            ],
            [
                'iata_code' => 'YYA',
                'name' => 'Yueyang Sanhe Airport',
                'iata_code_name' => 'YYA - Yueyang Sanhe Airport',
            ],
            [
                'iata_code' => 'LZH',
                'name' => 'Liuzhou Bailian Airport / Bailian Air Base',
                'iata_code_name' => 'LZH - Liuzhou Bailian Airport / Bailian Air Base',
            ],
            [
                'iata_code' => 'ZHA',
                'name' => 'Zhanjiang Wuchuan Airport',
                'iata_code_name' => 'ZHA - Zhanjiang Wuchuan Airport',
            ],
            [
                'iata_code' => 'CGO',
                'name' => 'Zhengzhou Xinzheng International Airport',
                'iata_code_name' => 'CGO - Zhengzhou Xinzheng International Airport',
            ],
            [
                'iata_code' => 'EHU',
                'name' => 'Ezhou Huahu Airport',
                'iata_code_name' => 'EHU - Ezhou Huahu Airport',
            ],
            [
                'iata_code' => 'ENH',
                'name' => 'Enshi Xujiaping Airport',
                'iata_code_name' => 'ENH - Enshi Xujiaping Airport',
            ],
            [
                'iata_code' => 'LHK',
                'name' => 'Guangzhou MR Air Base / Guanghua Airport',
                'iata_code_name' => 'LHK - Guangzhou MR Air Base / Guanghua Airport',
            ],
            [
                'iata_code' => 'WUH',
                'name' => 'Wuhan Tianhe International Airport',
                'iata_code_name' => 'WUH - Wuhan Tianhe International Airport',
            ],
            [
                'iata_code' => 'SHS',
                'name' => 'Jingzhou Shashi Airport',
                'iata_code_name' => 'SHS - Jingzhou Shashi Airport',
            ],
            [
                'iata_code' => 'LYA',
                'name' => 'Luoyang Beijiao Airport',
                'iata_code_name' => 'LYA - Luoyang Beijiao Airport',
            ],
            [
                'iata_code' => 'HPG',
                'name' => 'Shennongjia Hongping Airport',
                'iata_code_name' => 'HPG - Shennongjia Hongping Airport',
            ],
            [
                'iata_code' => 'WDS',
                'name' => 'Shiyan Wudangshan Airport',
                'iata_code_name' => 'WDS - Shiyan Wudangshan Airport',
            ],
            [
                'iata_code' => 'XFN',
                'name' => 'Xiangyang Liuji Airport',
                'iata_code_name' => 'XFN - Xiangyang Liuji Airport',
            ],
            [
                'iata_code' => 'XAI',
                'name' => 'Xinyang Minggang Airport',
                'iata_code_name' => 'XAI - Xinyang Minggang Airport',
            ],
            [
                'iata_code' => 'YIH',
                'name' => 'Yichang Sanxia Airport',
                'iata_code_name' => 'YIH - Yichang Sanxia Airport',
            ],
            [
                'iata_code' => 'HAK',
                'name' => 'Haikou Meilan International Airport',
                'iata_code_name' => 'HAK - Haikou Meilan International Airport',
            ],
            [
                'iata_code' => 'BAR',
                'name' => 'Qionghai Bo\'ao Airport',
                'iata_code_name' => 'BAR - Qionghai Bo\'ao Airport',
            ],
            [
                'iata_code' => 'SYX',
                'name' => 'Sanya Phoenix International Airport',
                'iata_code_name' => 'SYX - Sanya Phoenix International Airport',
            ],
            [
                'iata_code' => 'RGO',
                'name' => 'Orang (Chongjin) Airport',
                'iata_code_name' => 'RGO - Orang (Chongjin) Airport',
            ],
            [
                'iata_code' => 'FNJ',
                'name' => 'Pyongyang Sunan International Airport',
                'iata_code_name' => 'FNJ - Pyongyang Sunan International Airport',
            ],
            [
                'iata_code' => 'DSO',
                'name' => 'Sondok Airport',
                'iata_code_name' => 'DSO - Sondok Airport',
            ],
            [
                'iata_code' => 'DNH',
                'name' => 'Dunhuang Mogao International Airport',
                'iata_code_name' => 'DNH - Dunhuang Mogao International Airport',
            ],
            [
                'iata_code' => 'GMQ',
                'name' => 'Golog Maq锚n Airport',
                'iata_code_name' => 'GMQ - Golog Maq锚n Airport',
            ],
            [
                'iata_code' => 'GOQ',
                'name' => 'Golmud Airport',
                'iata_code_name' => 'GOQ - Golmud Airport',
            ],
            [
                'iata_code' => 'GYU',
                'name' => 'Guyuan Liupanshan Airport',
                'iata_code_name' => 'GYU - Guyuan Liupanshan Airport',
            ],
            [
                'iata_code' => 'HTT',
                'name' => 'Huatugou Airport',
                'iata_code_name' => 'HTT - Huatugou Airport',
            ],
            [
                'iata_code' => 'INC',
                'name' => 'Yinchuan Hedong International Airport',
                'iata_code_name' => 'INC - Yinchuan Hedong International Airport',
            ],
            [
                'iata_code' => 'LHW',
                'name' => 'Lanzhou Zhongchuan International Airport',
                'iata_code_name' => 'LHW - Lanzhou Zhongchuan International Airport',
            ],
            [
                'iata_code' => 'LNL',
                'name' => 'Longnan Chengzhou Airport',
                'iata_code_name' => 'LNL - Longnan Chengzhou Airport',
            ],
            [
                'iata_code' => 'IQN',
                'name' => 'Qingyang Xifeng Airport',
                'iata_code_name' => 'IQN - Qingyang Xifeng Airport',
            ],
            [
                'iata_code' => 'SIA',
                'name' => 'Xi\'an Xiguan Airport',
                'iata_code_name' => 'SIA - Xi\'an Xiguan Airport',
            ],
            [
                'iata_code' => 'THQ',
                'name' => 'Tianshui Maijishan Airport',
                'iata_code_name' => 'THQ - Tianshui Maijishan Airport',
            ],
            [
                'iata_code' => 'GXH',
                'name' => 'Gannan Xiahe Airport',
                'iata_code_name' => 'GXH - Gannan Xiahe Airport',
            ],
            [
                'iata_code' => 'XNN',
                'name' => 'Xining Caojiabao International Airport',
                'iata_code_name' => 'XNN - Xining Caojiabao International Airport',
            ],
            [
                'iata_code' => 'XIY',
                'name' => 'Xi\'an Xianyang International Airport',
                'iata_code_name' => 'XIY - Xi\'an Xianyang International Airport',
            ],
            [
                'iata_code' => 'ENY',
                'name' => 'Yan\'an Nanniwan Airport',
                'iata_code_name' => 'ENY - Yan\'an Nanniwan Airport',
            ],
            [
                'iata_code' => 'YUS',
                'name' => 'Yushu Batang Airport',
                'iata_code_name' => 'YUS - Yushu Batang Airport',
            ],
            [
                'iata_code' => 'ZHY',
                'name' => 'Zhongwei Shapotou Airport',
                'iata_code_name' => 'ZHY - Zhongwei Shapotou Airport',
            ],
            [
                'iata_code' => 'UMB',
                'name' => 'Kalumbila Airport',
                'iata_code_name' => 'UMB - Kalumbila Airport',
            ],
            [
                'iata_code' => 'AVK',
                'name' => 'Arvaikheer Airport',
                'iata_code_name' => 'AVK - Arvaikheer Airport',
            ],
            [
                'iata_code' => 'LTI',
                'name' => 'Altai Airport',
                'iata_code_name' => 'LTI - Altai Airport',
            ],
            [
                'iata_code' => 'BYN',
                'name' => 'Bayankhongor Airport',
                'iata_code_name' => 'BYN - Bayankhongor Airport',
            ],
            [
                'iata_code' => 'UGA',
                'name' => 'Bulgan Airport',
                'iata_code_name' => 'UGA - Bulgan Airport',
            ],
            [
                'iata_code' => 'UUN',
                'name' => 'Baruun Urt Airport',
                'iata_code_name' => 'UUN - Baruun Urt Airport',
            ],
            [
                'iata_code' => 'COQ',
                'name' => 'Choibalsan Airport',
                'iata_code_name' => 'COQ - Choibalsan Airport',
            ],
            [
                'iata_code' => 'UBN',
                'name' => 'Ulaanbaatar Chinggis Khaan International Airport',
                'iata_code_name' => 'UBN - Ulaanbaatar Chinggis Khaan International Airport',
            ],
            [
                'iata_code' => 'DLZ',
                'name' => 'Dalanzadgad Airport',
                'iata_code_name' => 'DLZ - Dalanzadgad Airport',
            ],
            [
                'iata_code' => 'HVD',
                'name' => 'Khovd Airport',
                'iata_code_name' => 'HVD - Khovd Airport',
            ],
            [
                'iata_code' => 'MXV',
                'name' => 'M枚r枚n Airport',
                'iata_code_name' => 'MXV - M枚r枚n Airport',
            ],
            [
                'iata_code' => 'ULN',
                'name' => 'Buyant-Ukhaa International Airport',
                'iata_code_name' => 'ULN - Buyant-Ukhaa International Airport',
            ],
            [
                'iata_code' => 'BSD',
                'name' => 'Baoshan Yunrui Airport',
                'iata_code_name' => 'BSD - Baoshan Yunrui Airport',
            ],
            [
                'iata_code' => 'CWJ',
                'name' => 'Cangyuan Washan Airport',
                'iata_code_name' => 'CWJ - Cangyuan Washan Airport',
            ],
            [
                'iata_code' => 'DLU',
                'name' => 'Dali Fengyi Airport',
                'iata_code_name' => 'DLU - Dali Fengyi Airport',
            ],
            [
                'iata_code' => 'DIG',
                'name' => 'Diqing Shangri-La Airport',
                'iata_code_name' => 'DIG - Diqing Shangri-La Airport',
            ],
            [
                'iata_code' => 'JHG',
                'name' => 'Xishuangbanna Gasa International Airport',
                'iata_code_name' => 'JHG - Xishuangbanna Gasa International Airport',
            ],
            [
                'iata_code' => 'JMJ',
                'name' => 'Lancang Jingmai Airport',
                'iata_code_name' => 'JMJ - Lancang Jingmai Airport',
            ],
            [
                'iata_code' => 'LNJ',
                'name' => 'Lincang Boshang Airport',
                'iata_code_name' => 'LNJ - Lincang Boshang Airport',
            ],
            [
                'iata_code' => 'LJG',
                'name' => 'Lijiang Sanyi International Airport',
                'iata_code_name' => 'LJG - Lijiang Sanyi International Airport',
            ],
            [
                'iata_code' => 'LUM',
                'name' => 'Dehong Mangshi Airport',
                'iata_code_name' => 'LUM - Dehong Mangshi Airport',
            ],
            [
                'iata_code' => 'KMG',
                'name' => 'Kunming Changshui International Airport',
                'iata_code_name' => 'KMG - Kunming Changshui International Airport',
            ],
            [
                'iata_code' => 'YUA',
                'name' => 'Yuanmou Air Base',
                'iata_code_name' => 'YUA - Yuanmou Air Base',
            ],
            [
                'iata_code' => 'XMN',
                'name' => 'Xiamen Gaoqi International Airport',
                'iata_code_name' => 'XMN - Xiamen Gaoqi International Airport',
            ],
            [
                'iata_code' => 'AQG',
                'name' => 'Anqing Tianzhushan Airport / Anqing North Air Base',
                'iata_code_name' => 'AQG - Anqing Tianzhushan Airport / Anqing North Air Base',
            ],
            [
                'iata_code' => 'BFU',
                'name' => 'Bengbu Tenghu Airport',
                'iata_code_name' => 'BFU - Bengbu Tenghu Airport',
            ],
            [
                'iata_code' => 'CZX',
                'name' => 'Changzhou Benniu International Airport',
                'iata_code_name' => 'CZX - Changzhou Benniu International Airport',
            ],
            [
                'iata_code' => 'KHN',
                'name' => 'Nanchang Changbei International Airport',
                'iata_code_name' => 'KHN - Nanchang Changbei International Airport',
            ],
            [
                'iata_code' => 'DOY',
                'name' => 'Dongying Shengli Airport',
                'iata_code_name' => 'DOY - Dongying Shengli Airport',
            ],
            [
                'iata_code' => 'FUG',
                'name' => 'Fuyang Xiguan Airport',
                'iata_code_name' => 'FUG - Fuyang Xiguan Airport',
            ],
            [
                'iata_code' => 'FOC',
                'name' => 'Fuzhou Changle International Airport',
                'iata_code_name' => 'FOC - Fuzhou Changle International Airport',
            ],
            [
                'iata_code' => 'HGH',
                'name' => 'Hangzhou Xiaoshan International Airport',
                'iata_code_name' => 'HGH - Hangzhou Xiaoshan International Airport',
            ],
            [
                'iata_code' => 'HZA',
                'name' => 'Heze Mudan Airport',
                'iata_code_name' => 'HZA - Heze Mudan Airport',
            ],
            [
                'iata_code' => 'JDZ',
                'name' => 'Jingdezhen Luojia Airport',
                'iata_code_name' => 'JDZ - Jingdezhen Luojia Airport',
            ],
            [
                'iata_code' => 'JNG',
                'name' => 'Jining Da\'an Airport',
                'iata_code_name' => 'JNG - Jining Da\'an Airport',
            ],
            [
                'iata_code' => 'TNA',
                'name' => 'Jinan Yaoqiang International Airport',
                'iata_code_name' => 'TNA - Jinan Yaoqiang International Airport',
            ],
            [
                'iata_code' => 'JUZ',
                'name' => 'Quzhou Airport',
                'iata_code_name' => 'JUZ - Quzhou Airport',
            ],
            [
                'iata_code' => 'LYG',
                'name' => 'Lianyungang Huaguoshan International Airport',
                'iata_code_name' => 'LYG - Lianyungang Huaguoshan International Airport',
            ],
            [
                'iata_code' => 'LCX',
                'name' => 'Liancheng Guanzhishan Airport',
                'iata_code_name' => 'LCX - Liancheng Guanzhishan Airport',
            ],
            [
                'iata_code' => 'HYN',
                'name' => 'Taizhou Luqiao Airport',
                'iata_code_name' => 'HYN - Taizhou Luqiao Airport',
            ],
            [
                'iata_code' => 'LYI',
                'name' => 'Linyi Qiyang Airport',
                'iata_code_name' => 'LYI - Linyi Qiyang Airport',
            ],
            [
                'iata_code' => 'NGB',
                'name' => 'Ningbo Lishe International Airport',
                'iata_code_name' => 'NGB - Ningbo Lishe International Airport',
            ],
            [
                'iata_code' => 'NKG',
                'name' => 'Nanjing Lukou International Airport',
                'iata_code_name' => 'NKG - Nanjing Lukou International Airport',
            ],
            [
                'iata_code' => 'NTG',
                'name' => 'Nantong Xingdong International Airport',
                'iata_code_name' => 'NTG - Nantong Xingdong International Airport',
            ],
            [
                'iata_code' => 'HFE',
                'name' => 'Hefei Xinqiao International Airport',
                'iata_code_name' => 'HFE - Hefei Xinqiao International Airport',
            ],
            [
                'iata_code' => 'PVG',
                'name' => 'Shanghai Pudong International Airport',
                'iata_code_name' => 'PVG - Shanghai Pudong International Airport',
            ],
            [
                'iata_code' => 'TAO',
                'name' => 'Qingdao Jiaodong International Airport',
                'iata_code_name' => 'TAO - Qingdao Jiaodong International Airport',
            ],
            [
                'iata_code' => 'JJN',
                'name' => 'Quanzhou Jinjiang International Airport',
                'iata_code_name' => 'JJN - Quanzhou Jinjiang International Airport',
            ],
            [
                'iata_code' => 'RUG',
                'name' => 'Rugao Air Base',
                'iata_code_name' => 'RUG - Rugao Air Base',
            ],
            [
                'iata_code' => 'RIZ',
                'name' => 'Rizhao Shanzihe Airport',
                'iata_code_name' => 'RIZ - Rizhao Shanzihe Airport',
            ],
            [
                'iata_code' => 'HIA',
                'name' => 'Huai\'an Lianshui International Airport',
                'iata_code_name' => 'HIA - Huai\'an Lianshui International Airport',
            ],
            [
                'iata_code' => 'SQJ',
                'name' => 'Sanming Shaxian Airport',
                'iata_code_name' => 'SQJ - Sanming Shaxian Airport',
            ],
            [
                'iata_code' => 'SQD',
                'name' => 'Shangrao Sanqingshan Airport',
                'iata_code_name' => 'SQD - Shangrao Sanqingshan Airport',
            ],
            [
                'iata_code' => 'SHA',
                'name' => 'Shanghai Hongqiao International Airport',
                'iata_code_name' => 'SHA - Shanghai Hongqiao International Airport',
            ],
            [
                'iata_code' => 'SZV',
                'name' => 'Suzhou Guangfu Airport',
                'iata_code_name' => 'SZV - Suzhou Guangfu Airport',
            ],
            [
                'iata_code' => 'TXN',
                'name' => 'Tunxi International Airport',
                'iata_code_name' => 'TXN - Tunxi International Airport',
            ],
            [
                'iata_code' => 'WHA',
                'name' => 'Wuhu Xuanzhou Airport',
                'iata_code_name' => 'WHA - Wuhu Xuanzhou Airport',
            ],
            [
                'iata_code' => 'WEF',
                'name' => 'Weifang Nanyuan Airport',
                'iata_code_name' => 'WEF - Weifang Nanyuan Airport',
            ],
            [
                'iata_code' => 'WEH',
                'name' => 'Weihai Dashuibo Airport',
                'iata_code_name' => 'WEH - Weihai Dashuibo Airport',
            ],
            [
                'iata_code' => 'WUX',
                'name' => 'Sunan Shuofang International Airport',
                'iata_code_name' => 'WUX - Sunan Shuofang International Airport',
            ],
            [
                'iata_code' => 'WUS',
                'name' => 'Nanping Wuyishan Airport',
                'iata_code_name' => 'WUS - Nanping Wuyishan Airport',
            ],
            [
                'iata_code' => 'WNZ',
                'name' => 'Wenzhou Longwan International Airport',
                'iata_code_name' => 'WNZ - Wenzhou Longwan International Airport',
            ],
            [
                'iata_code' => 'XUZ',
                'name' => 'Xuzhou Guanyin International Airport',
                'iata_code_name' => 'XUZ - Xuzhou Guanyin International Airport',
            ],
            [
                'iata_code' => 'YTY',
                'name' => 'Yangzhou Taizhou Airport',
                'iata_code_name' => 'YTY - Yangzhou Taizhou Airport',
            ],
            [
                'iata_code' => 'YIC',
                'name' => 'Yichun Mingyueshan Airport',
                'iata_code_name' => 'YIC - Yichun Mingyueshan Airport',
            ],
            [
                'iata_code' => 'YNZ',
                'name' => 'Yancheng Nanyang International Airport',
                'iata_code_name' => 'YNZ - Yancheng Nanyang International Airport',
            ],
            [
                'iata_code' => 'YNT',
                'name' => 'Yantai Penglai International Airport',
                'iata_code_name' => 'YNT - Yantai Penglai International Airport',
            ],
            [
                'iata_code' => 'YIW',
                'name' => 'Yiwu Airport',
                'iata_code_name' => 'YIW - Yiwu Airport',
            ],
            [
                'iata_code' => 'HSN',
                'name' => 'Zhoushan Putuoshan Airport',
                'iata_code_name' => 'HSN - Zhoushan Putuoshan Airport',
            ],
            [
                'iata_code' => 'NGQ',
                'name' => 'Ngari Gunsa Airport',
                'iata_code_name' => 'NGQ - Ngari Gunsa Airport',
            ],
            [
                'iata_code' => 'AVA',
                'name' => 'Anshun Huangguoshu Airport',
                'iata_code_name' => 'AVA - Anshun Huangguoshu Airport',
            ],
            [
                'iata_code' => 'BPX',
                'name' => 'Qamdo Bangda Airport',
                'iata_code_name' => 'BPX - Qamdo Bangda Airport',
            ],
            [
                'iata_code' => 'BFJ',
                'name' => 'Bijie Feixiong Airport',
                'iata_code_name' => 'BFJ - Bijie Feixiong Airport',
            ],
            [
                'iata_code' => 'CKG',
                'name' => 'Chongqing Jiangbei International Airport',
                'iata_code_name' => 'CKG - Chongqing Jiangbei International Airport',
            ],
            [
                'iata_code' => 'DZH',
                'name' => 'Dazhou Jinya Airport',
                'iata_code_name' => 'DZH - Dazhou Jinya Airport',
            ],
            [
                'iata_code' => 'DCY',
                'name' => 'Daocheng Yading Airport',
                'iata_code_name' => 'DCY - Daocheng Yading Airport',
            ],
            [
                'iata_code' => 'GYS',
                'name' => 'Guangyuan Panlong Airport',
                'iata_code_name' => 'GYS - Guangyuan Panlong Airport',
            ],
            [
                'iata_code' => 'KWE',
                'name' => 'Guiyang Longdongbao International Airport',
                'iata_code_name' => 'KWE - Guiyang Longdongbao International Airport',
            ],
            [
                'iata_code' => 'AHJ',
                'name' => 'Hongyuan Airport',
                'iata_code_name' => 'AHJ - Hongyuan Airport',
            ],
            [
                'iata_code' => 'JZH',
                'name' => 'Jiuzhai Huanglong Airport',
                'iata_code_name' => 'JZH - Jiuzhai Huanglong Airport',
            ],
            [
                'iata_code' => 'KGT',
                'name' => 'Kangding Airport',
                'iata_code_name' => 'KGT - Kangding Airport',
            ],
            [
                'iata_code' => 'KJH',
                'name' => 'Kaili Huangping Airport',
                'iata_code_name' => 'KJH - Kaili Huangping Airport',
            ],
            [
                'iata_code' => 'LXA',
                'name' => 'Lhasa Gonggar Airport',
                'iata_code_name' => 'LXA - Lhasa Gonggar Airport',
            ],
            [
                'iata_code' => 'LZO',
                'name' => 'Luzhou Yunlong Airport',
                'iata_code_name' => 'LZO - Luzhou Yunlong Airport',
            ],
            [
                'iata_code' => 'WMT',
                'name' => 'Zunyi Maotai Airport',
                'iata_code_name' => 'WMT - Zunyi Maotai Airport',
            ],
            [
                'iata_code' => 'MIG',
                'name' => 'Mianyang Nanjiao Airport',
                'iata_code_name' => 'MIG - Mianyang Nanjiao Airport',
            ],
            [
                'iata_code' => 'HZH',
                'name' => 'Liping Airport',
                'iata_code_name' => 'HZH - Liping Airport',
            ],
            [
                'iata_code' => 'LZY',
                'name' => 'Nyingchi Mainling Airport',
                'iata_code_name' => 'LZY - Nyingchi Mainling Airport',
            ],
            [
                'iata_code' => 'LPF',
                'name' => 'Liupanshui Yuezhao Airport',
                'iata_code_name' => 'LPF - Liupanshui Yuezhao Airport',
            ],
            [
                'iata_code' => 'JIQ',
                'name' => 'Qianjiang Wulingshan Airport',
                'iata_code_name' => 'JIQ - Qianjiang Wulingshan Airport',
            ],
            [
                'iata_code' => 'RKZ',
                'name' => 'Xigaze Peace Airport / Shigatse Air Base',
                'iata_code_name' => 'RKZ - Xigaze Peace Airport / Shigatse Air Base',
            ],
            [
                'iata_code' => 'TCZ',
                'name' => 'Tengchong Tuofeng Airport',
                'iata_code_name' => 'TCZ - Tengchong Tuofeng Airport',
            ],
            [
                'iata_code' => 'TFU',
                'name' => 'Chengdu Tianfu International Airport',
                'iata_code_name' => 'TFU - Chengdu Tianfu International Airport',
            ],
            [
                'iata_code' => 'TEN',
                'name' => 'Tongren Fenghuang Airport',
                'iata_code_name' => 'TEN - Tongren Fenghuang Airport',
            ],
            [
                'iata_code' => 'CTU',
                'name' => 'Chengdu Shuangliu International Airport',
                'iata_code_name' => 'CTU - Chengdu Shuangliu International Airport',
            ],
            [
                'iata_code' => 'CQW',
                'name' => 'Chongqing Xiann眉shan Airport',
                'iata_code_name' => 'CQW - Chongqing Xiann眉shan Airport',
            ],
            [
                'iata_code' => 'XIC',
                'name' => 'Xichang Qingshan Airport',
                'iata_code_name' => 'XIC - Xichang Qingshan Airport',
            ],
            [
                'iata_code' => 'YBP',
                'name' => 'Yibin Wuliangye Airport',
                'iata_code_name' => 'YBP - Yibin Wuliangye Airport',
            ],
            [
                'iata_code' => 'ACX',
                'name' => 'Xingyi Wanfenglin Airport',
                'iata_code_name' => 'ACX - Xingyi Wanfenglin Airport',
            ],
            [
                'iata_code' => 'PZI',
                'name' => 'Panzhihua Bao\'anying Airport',
                'iata_code_name' => 'PZI - Panzhihua Bao\'anying Airport',
            ],
            [
                'iata_code' => 'AKU',
                'name' => 'Aksu Hongqipo Airport',
                'iata_code_name' => 'AKU - Aksu Hongqipo Airport',
            ],
            [
                'iata_code' => 'AAT',
                'name' => 'Altay Xuedu Airport',
                'iata_code_name' => 'AAT - Altay Xuedu Airport',
            ],
            [
                'iata_code' => 'BPL',
                'name' => 'Bole Alashankou Airport',
                'iata_code_name' => 'BPL - Bole Alashankou Airport',
            ],
            [
                'iata_code' => 'IQM',
                'name' => 'Qiemo Yudu Airport',
                'iata_code_name' => 'IQM - Qiemo Yudu Airport',
            ],
            [
                'iata_code' => 'FYN',
                'name' => 'Fuyun Koktokay Airport',
                'iata_code_name' => 'FYN - Fuyun Koktokay Airport',
            ],
            [
                'iata_code' => 'HMI',
                'name' => 'Hami Airport',
                'iata_code_name' => 'HMI - Hami Airport',
            ],
            [
                'iata_code' => 'KRL',
                'name' => 'Korla Licheng Airport',
                'iata_code_name' => 'KRL - Korla Licheng Airport',
            ],
            [
                'iata_code' => 'KJI',
                'name' => 'Burqin Kanas Airport',
                'iata_code_name' => 'KJI - Burqin Kanas Airport',
            ],
            [
                'iata_code' => 'NLT',
                'name' => 'Xinyuan Nalati Airport',
                'iata_code_name' => 'NLT - Xinyuan Nalati Airport',
            ],
            [
                'iata_code' => 'RQA',
                'name' => 'Ruoqiang Loulan Airport',
                'iata_code_name' => 'RQA - Ruoqiang Loulan Airport',
            ],
            [
                'iata_code' => 'QSZ',
                'name' => 'Shache Airport',
                'iata_code_name' => 'QSZ - Shache Airport',
            ],
            [
                'iata_code' => 'KHG',
                'name' => 'Kashgar Laining International Airport',
                'iata_code_name' => 'KHG - Kashgar Laining International Airport',
            ],
            [
                'iata_code' => 'SXJ',
                'name' => 'Shanshan Airport',
                'iata_code_name' => 'SXJ - Shanshan Airport',
            ],
            [
                'iata_code' => 'TLQ',
                'name' => 'Turpan Jiaohe Airport',
                'iata_code_name' => 'TLQ - Turpan Jiaohe Airport',
            ],
            [
                'iata_code' => 'HTN',
                'name' => 'Hotan Airport',
                'iata_code_name' => 'HTN - Hotan Airport',
            ],
            [
                'iata_code' => 'URC',
                'name' => '脺r眉mqi Tianshan International Airport',
                'iata_code_name' => 'URC - 脺r眉mqi Tianshan International Airport',
            ],
            [
                'iata_code' => 'AOG',
                'name' => 'Anshan Teng\'ao Airport / Anshan Air Base',
                'iata_code_name' => 'AOG - Anshan Teng\'ao Airport / Anshan Air Base',
            ],
            [
                'iata_code' => 'DBC',
                'name' => 'Baicheng Chang\'an Airport',
                'iata_code_name' => 'DBC - Baicheng Chang\'an Airport',
            ],
            [
                'iata_code' => 'NBS',
                'name' => 'Changbaishan Airport',
                'iata_code_name' => 'NBS - Changbaishan Airport',
            ],
            [
                'iata_code' => 'CGQ',
                'name' => 'Changchun Longjia International Airport',
                'iata_code_name' => 'CGQ - Changchun Longjia International Airport',
            ],
            [
                'iata_code' => 'CNI',
                'name' => 'Changhai Airport',
                'iata_code_name' => 'CNI - Changhai Airport',
            ],
            [
                'iata_code' => 'CHG',
                'name' => 'Chaoyang Airport',
                'iata_code_name' => 'CHG - Chaoyang Airport',
            ],
            [
                'iata_code' => 'DDG',
                'name' => 'Dandong Langtou Airport',
                'iata_code_name' => 'DDG - Dandong Langtou Airport',
            ],
            [
                'iata_code' => 'DTU',
                'name' => 'Wudalianchi Dedu Airport',
                'iata_code_name' => 'DTU - Wudalianchi Dedu Airport',
            ],
            [
                'iata_code' => 'FYJ',
                'name' => 'Fuyuan Dongji Airport',
                'iata_code_name' => 'FYJ - Fuyuan Dongji Airport',
            ],
            [
                'iata_code' => 'HEK',
                'name' => 'Heihe Aihui Airport',
                'iata_code_name' => 'HEK - Heihe Aihui Airport',
            ],
            [
                'iata_code' => 'JGD',
                'name' => 'Daxing\'anling Elunchun Airport',
                'iata_code_name' => 'JGD - Daxing\'anling Elunchun Airport',
            ],
            [
                'iata_code' => 'JMU',
                'name' => 'Jiamusi Dongjiao Airport',
                'iata_code_name' => 'JMU - Jiamusi Dongjiao Airport',
            ],
            [
                'iata_code' => 'JSJ',
                'name' => 'Jiansanjiang Shidi Airport',
                'iata_code_name' => 'JSJ - Jiansanjiang Shidi Airport',
            ],
            [
                'iata_code' => 'JXA',
                'name' => 'Jixi Xingkaihu Airport',
                'iata_code_name' => 'JXA - Jixi Xingkaihu Airport',
            ],
            [
                'iata_code' => 'JNZ',
                'name' => 'Jinzhou Bay Airport',
                'iata_code_name' => 'JNZ - Jinzhou Bay Airport',
            ],
            [
                'iata_code' => 'LDS',
                'name' => 'Yichun Lindu Airport',
                'iata_code_name' => 'LDS - Yichun Lindu Airport',
            ],
            [
                'iata_code' => 'MDG',
                'name' => 'Mudanjiang Hailang International Airport',
                'iata_code_name' => 'MDG - Mudanjiang Hailang International Airport',
            ],
            [
                'iata_code' => 'OHE',
                'name' => 'Mohe Gulian Airport',
                'iata_code_name' => 'OHE - Mohe Gulian Airport',
            ],
            [
                'iata_code' => 'NDG',
                'name' => 'Qiqihar Sanjiazi Airport',
                'iata_code_name' => 'NDG - Qiqihar Sanjiazi Airport',
            ],
            [
                'iata_code' => 'YSQ',
                'name' => 'Songyuan Chaganhu Airport',
                'iata_code_name' => 'YSQ - Songyuan Chaganhu Airport',
            ],
            [
                'iata_code' => 'DLC',
                'name' => 'Dalian Zhoushuizi International Airport',
                'iata_code_name' => 'DLC - Dalian Zhoushuizi International Airport',
            ],
            [
                'iata_code' => 'TNH',
                'name' => 'Tonghua Sanyuanpu Airport',
                'iata_code_name' => 'TNH - Tonghua Sanyuanpu Airport',
            ],
            [
                'iata_code' => 'SHE',
                'name' => 'Shenyang Taoxian International Airport',
                'iata_code_name' => 'SHE - Shenyang Taoxian International Airport',
            ],
            [
                'iata_code' => 'XEN',
                'name' => 'Xingcheng Air Base',
                'iata_code_name' => 'XEN - Xingcheng Air Base',
            ],
            [
                'iata_code' => 'YNJ',
                'name' => 'Yanji Chaoyangchuan Airport',
                'iata_code_name' => 'YNJ - Yanji Chaoyangchuan Airport',
            ],
            [
                'iata_code' => 'YKH',
                'name' => 'Yingkou Lanqi Airport',
                'iata_code_name' => 'YKH - Yingkou Lanqi Airport',
            ],
        ];

        DB::table('airports')->insert($airports);
    }
}

-- phpMyAdmin SQL Dump
-- version 2.8.0.3
-- http://www.phpmyadmin.net
-- 
-- Host: localhost
-- Generation Time: Jan 27, 2007 at 11:38 PM
-- Server version: 5.0.20
-- PHP Version: 5.1.2
-- 
-- Database: `tmrcweb`
-- 

-- --------------------------------------------------------

-- 
-- Table structure for table `associate`
-- 

CREATE TABLE `associate` (
  `id` int(4) NOT NULL auto_increment,
  `firm` varchar(255) collate latin1_general_ci NOT NULL,
  `address` varchar(500) collate latin1_general_ci default NULL,
  `phone` varchar(50) collate latin1_general_ci default NULL,
  `fax` varchar(50) collate latin1_general_ci default NULL,
  `email` varchar(255) collate latin1_general_ci default NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=5 ;

-- 
-- Dumping data for table `associate`
-- 

INSERT INTO `associate` (`id`, `firm`, `address`, `phone`, `fax`, `email`) VALUES (1, 'Analysys  Consulting Limited', 'St Giles Court,<br />  24 Castle Street,<br />  Cambridge <br />  CB3 0AJ, UK <br />', '+44 1223 460600', '+44 1223 460866', 'graham.Johnson@analysys.com');
INSERT INTO `associate` (`id`, `firm`, `address`, `phone`, `fax`, `email`) VALUES (2, 'British  Power International', 'The Octagon, Middleborough Colchester, Essex CO1 1TG, <br />  United Kingdom<br />', '+44 (0) 1206 719400', '+44 (0) 1206 719432', 'bill.slegg@bpienergy.com');
INSERT INTO `associate` (`id`, `firm`, `address`, `phone`, `fax`, `email`) VALUES (3, 'Zafar &amp;  Company', 'Cost &amp; Management Accountants<br />  Iqbal Complex, Rahim Yar Khan<br />', '0731-74567, 74557', '0731-71223', 'omraiz@brain.net.pk');
INSERT INTO `associate` (`id`, `firm`, `address`, `phone`, `fax`, `email`) VALUES (4, 'Khan Law Chambers', 'Advocates, Solicitors &amp; Tax Consultants<br />  22, Wali Center, Fazal-ul-Haq Road Blue Area <br />  Islamabad&nbsp; <br />', '051-2822195', '00', '00');

-- --------------------------------------------------------

-- 
-- Table structure for table `clients`
-- 

CREATE TABLE `clients` (
  `id` int(4) NOT NULL auto_increment,
  `client` varchar(500) collate latin1_general_ci NOT NULL,
  `detail` mediumtext collate latin1_general_ci,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=15 ;

-- 
-- Dumping data for table `clients`
-- 

INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (1, 'Pakistan Telecommunication Company Limited (PTCL)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (2, 'Army Welfare Trust (AWT) Group', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (3, 'Ferozsons Laboratories Limited ', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (4, 'Al-Technique Corporation of Pakistan (Pvt.) Limited a subsidiary of Pakistan Atomic Energy Commission ', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (5, 'APFOL LO/FTF- a Swedish NGO in Joint Venture with All Pakistan Federation of Labor (APFOL)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (6, 'Fazal Group of Companies', '  <ol>\r\n    <li>Fazal Steel Mills (Private) Limited</li>\r\n    <li>Barkat Rice Mills&nbsp; (Private) Limited</li>\r\n    <li>Mat Cast (Private) Limited</li>\r\n    <li>Long Grain Rice (Private) Limited</li>\r\n    <li>Aziz Textile Mills (Pvt.) Limited</li>\r\n    <li>KarimAziz Industries (Pvt.) Limited</li>\r\n  </ol>');
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (7, 'Central Board of Revenue (CBR)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (8, 'Small & Medium Enterprise Development Authority (SMEDA)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (9, 'United Nations Development Program (UNDP)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (10, 'Pangraphics (Pvt.) Limited', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (11, 'Adgroup (Pvt.) Limited ? (An Advertising Agency)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (12, 'Al-Hasnain Hatchery (Pvt.) Limited ', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (13, 'Zamooq (Private) Limited. (Payphone Company)', NULL);
INSERT INTO `clients` (`id`, `client`, `detail`) VALUES (14, 'P&P (Private) Limited', NULL);

-- --------------------------------------------------------

-- 
-- Table structure for table `news`
-- 

CREATE TABLE `news` (
  `id` int(4) NOT NULL auto_increment,
  `date` date NOT NULL,
  `expdate` date default NULL,
  `title` varchar(255) collate latin1_general_ci NOT NULL,
  `detail` mediumtext collate latin1_general_ci NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=7 ;

-- 
-- Dumping data for table `news`
-- 

INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (1, '2007-01-25', NULL, 'Budget for Year 2006-2007 annouced', 'Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');
INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (2, '2007-01-25', NULL, 'Project for Fazal Steel Mill in Deployement Phase', 'Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');
INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (3, '2007-01-25', NULL, 'Postal Address Changed. Shifted to Blue Area Islamabad ', 'Postal Address Changed. Shifted to Blue Area Islamabad Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');
INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (4, '2007-01-25', NULL, 'Budget for Year 2006-2007 annouced', 'Postal Address Changed. Shifted to Blue Area Islamabad Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');
INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (5, '2007-01-25', NULL, 'Project for Fazal Steel Mill in Deployement Phase ', 'Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');
INSERT INTO `news` (`id`, `date`, `expdate`, `title`, `detail`) VALUES (6, '2007-01-25', NULL, 'Postal Address Changed. Shifted to Blue Area Islamabad', 'Our aim is to provide the Management with maximum information about their liquidity, leverage, financial position and profitability. We suggest the ways, after studying existing system, how cost and expenses can be minimized in order to maximize profits. ');

-- --------------------------------------------------------

-- 
-- Table structure for table `services`
-- 

CREATE TABLE `services` (
  `id` int(4) NOT NULL auto_increment,
  `service` varchar(255) collate latin1_general_ci NOT NULL,
  `servicedetail` mediumtext collate latin1_general_ci NOT NULL,
  `tmrc` tinyint(1) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci AUTO_INCREMENT=10 ;

-- 
-- Dumping data for table `services`
-- 

INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (1, 'Management Consulting', '<ul>  <li>Preparation of Pre-Feasibility Studies/  Feasibility Studies (Financial, Technical and Marketing) for the new and  existing projects, </li>\r\n  <li>Preparation of Business Plans, Budgets and  Forecasts</li>\r\n  <li>Research, Analysis and Implementation of  Activity Based Costing (ABC),</li>\r\n  <li>Conduct surveys, public opinions, preparation of  questionnaires, Compilation and Analysis of the results </li>\r\n  <li>Micro Finance Consultancy,</li>\r\n  <li>Project Evaluation to check productivity,  performance and profitability,</li>\r\n  <li>Capital Expenditure Planning Evaluation &amp;  Control,</li>\r\n  <li>Rehabilitation of Sick Industrial Units,</li>\r\n  <li>Mergers and Acquisitions,</li>\r\n  <li>Preparation of Budgets and Forecasts,</li>\r\n  <li>Industrial &amp; Commercial Management issues  and preparation of bids,</li>\r\n  <li>Setting up Policies and Procedures, Internal  Control Procedures, Accounts Receivable/ Payable Policies etc.</li>\r\n  <li>Time Series Analysis,</li>\r\n  <li>Risk Analysis,</li>\r\n  <li>Offshore Data Entry</li>\r\n  <li>Reporting on behalf of clients</li>\r\n  <li>Analysis &amp; Implementation of Pricing  Strategies</li>\r\n</ul>', 1);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (2, 'Accoundting & Financial Managment', '    <ul>\r\n      <li>Study, review, design &amp; implementation of  Manual &amp; Computerized Financial &amp; Cost Accounting Information Systems  according to the requirements of the clients.</li>\r\n      <li>Development and Implementation of Internal  Control &amp; Documentation Procedures,</li>\r\n      <li>Customization &amp; Installation of Available  Accounting Software &amp; Users Training</li>\r\n      <li>Supervision of Finance Department of Companies,</li>\r\n      <li>Monthly and Annual Financial Reporting,  including the Preparation of Financial Statements, Cash Flows Statements, Notes  to the Accounts, </li>\r\n      <li>Ratio Analysis (Profitability, Liquidity,  Activity, Returns, Risk etc.) </li>\r\n      <li>Maintenance of records &amp; data entry on  behalf of clients,</li>\r\n      <li>Analysis of Financial Statements, </li>\r\n      <li>Payroll Preparation and Management,</li>\r\n      <li>Consultancy regarding decision making about  financing through lease, borrowing or other alternatives available.</li>\r\n    </ul>', 0);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (3, 'Costing & Ragulatory Accounts', '<p>We develop Costing Systems and Cost  Control Procedures. After Studying Manufacturing Process, we suggest our  clients which Costing System suits their requirement.</p>\r\n<p>TMRC also provides consultancy  about cost cutting techniques. We analyze the current Costing System, highlight  the weak areas and suggest actions to improve the system.</p>\r\n<p>Following are some of the areas,  where we can assist our clients:</p>\r\n<p><strong>Costing  Systems:&nbsp;</strong></p>\r\n<ol>\r\n  <li>Process Costing </li>\r\n  <li>Job-Order Costing </li>\r\n  <li>Activity Based Costing </li>\r\n</ol>\r\n<p><strong>Regulatory  Accounting:&nbsp;</strong></p>\r\n<ol>\r\n  <li>Preparation of Uniform System of Accounts for  Regulatory Bodies</li>\r\n  <li>Service Costing and Tariffs Determination</li>\r\n  <li>Cost Modeling and Regulatory Accounting </li>\r\n</ol>\r\n<p><strong>Analysis:</strong></p>\r\n<ul>\r\n  <li>Budgeting &amp; Planning </li>\r\n  <li>Variance Analysis </li>\r\n  <li>Cost of Production Reports, </li>\r\n  <li>Product Costs Analysis </li>\r\n  <li>Cost Segregation and Allocation, </li>\r\n  <li>Cost, Profit, Volume Analysis, </li>\r\n  <li>Risk Analysis, </li>\r\n  <li>Analysis of Capacity Utilization, Idle Capacity  and suggestions to utilize optimal capacity </li>\r\n  <li>Computerization of the Costing System</li>\r\n</ul>', 0);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (4, 'Audit & Assurance', '<ul>\r\n  <li>Performance evaluation audit</li>\r\n  <li>Cost audit </li>\r\n  <li>Financial Audit </li>\r\n  <li>Management audit</li>\r\n  <li>Internal Audit</li>\r\n  <li>Certification of Borrowers Accounts for Banks  and Other Financial Institutions in accordance with the Prudential Regulations.</li>\r\n  <li>Special Purpose Audits including Investigative  Audits</li>\r\n  <li>Physical Verification of Inventories</li>\r\n  <li>Fixed Assets Verification</li>\r\n  <li>Due Diligence</li>\r\n</ul>', 0);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (5, 'HRM & Tranning', '<p><strong>Human Resource Services </strong></p>\r\n<p>Efficient  and Professional Human Resource creates value for their organizations. We  assist Organizations in the recruitment of high-caliber, professional staff  according to their requirements.&nbsp;&nbsp;<br />\r\n  We assist  in:</p>\r\n<ol>\r\n  <li>Human Resource Requirement Analysis, </li>\r\n  <li>Resume collection and screening, </li>\r\n  <li>Interviewing, </li>\r\n  <li>Reference and Employment History, Confirmation, </li>\r\n  <li>Recruitment &amp; Job Offers Preparation,&nbsp; </li>\r\n  <li>Preparation of Job Description, </li>\r\n  <li>Training</li>\r\n</ol>\r\n<p><strong>Pre-Job Training </strong></p>\r\n<p>Employers hire people who have the knowledge and skills  required in today''s more competitive and demanding jobs market.&nbsp;</p>\r\n<p>Qualified and studying professional find it difficult to  start practical career due to lack of market knowledge, practical exposure,  proper guidance and other pre-requisite skills.&nbsp; To solve these problems  and start the career in a more confident way, TMRC provides pre-job training to  such professionals in the area of Accounting, Finance, Administration, Taxation  and Consultancy etc. Our services include:</p>\r\n<ol>\r\n  <li>Career Assessment, counseling&nbsp; </li>\r\n  <li>Resume writing, cover letters, interviewing  techniques </li>\r\n  <li>Work history, skills identification </li>\r\n  <li>Market information, occupational trends </li>\r\n  <li>Awareness of Office Environment, </li>\r\n  <li>Training about Basic Documentation, </li>\r\n  <li>Knowledge of Computerized Accounting, </li>\r\n  <li>Use of Microsoft Word and Excel in Office Work  and Preparation of Reports, </li>\r\n</ol>\r\n<p>\r\n  <strong>On-The-Job Training</strong></p>\r\n<p>TMRC assists Organizations to utilize their Human Resources  in the optimal manner. Employees are trained to understand the work  requirements so that they may be able to communicate and report relevant  information for&nbsp; decision-making. TMRC provides On-The-Job-Training to  employed professional especially in the area of Accounting, Finance,  Administration, Taxation and Consultancy etc. Our services include:</p>\r\n<ol>\r\n<ul>\r\n  <li>Skills identification </li>\r\n  <li>Training about Documentation/ Processes, </li>\r\n  <li>Knowledge of Computerized Accounting, </li>\r\n  <li>Use of Microsoft Word and Excel in Office Work  and Preparation of Reports, </li>\r\n</ul>', 0);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (6, 'Tax & Corporate Management', '<p><strong>Corporate Compliance</strong></p>\r\n<ol>\r\n  <li>Incorporation &amp; Registration of Companies  &amp; Firms,</li>\r\n  <li>Incorporation of Branch/ Liaison Offices of  Foreign Companies in Pakistan,</li>\r\n  <li>Preparation of Memorandum and Articles of  Association,</li>\r\n  <li>Preparations &amp; filing of statutory returns  Required under Companies Ordinance 1984,</li>\r\n  <li>Preparation of documents for the Certificate of  Commencement of Business of Public Limited Companies,</li>\r\n  <li>Enlistment of Companies in Stock Exchange,</li>\r\n  <li>Conversion of Private Limited Companies into Public  Limited Companies,</li>\r\n  <li>Winding up of Companies,</li>\r\n  <li>Mergers &amp; Acquisitions,</li>\r\n  <li>Business Valuation,</li>\r\n  <li>Inspection of Records at Security &amp; Exchange  Commission of Pakistan  (SECP),</li>\r\n  <li>Registration with Board of Investment (BOI) Pakistan.</li>\r\n</ol>\r\n<p>&nbsp;</p>\r\n<p><strong>Tax Compliance</strong></p>\r\n<p>\r\n  We provide a complete  and comprehensive range of Income Tax, General Sales Tax (GST), Customs and  Central Excise services. <br />\r\n  The Pakistan  tax system is said to be complex, confusing and ever-changing. There is a risk  of penalties and interest charges on late tax payments, late filing of returns  &amp; others obligation under Tax Laws. Businessmen are not supposed to be the  tax experts. Therefore they need the services of tax consultants to avoid such  inconvenience. We transform the complex regulations of Tax laws into simple  advice. We also remind you of important payment deadlines. We strive for the  minimum payments within the ambit of law. We assist you to make full use of all  your exemptions and relief available in the law. <br />\r\nOur Tax Compliance services  include:</p>\r\n<p><em>Income Tax  Consultancy: </em></p>\r\n<ol>\r\n  <li>Filing of Annual Income Tax Returns, </li>\r\n  <li>Monthly and Quarterly Statements required under  Income Tax Ordinance 2001, </li>\r\n  <li>Appearance before Income Tax Authorities, </li>\r\n  <li>Appeals and Revisions, </li>\r\n  <li>Consultancy in processing Income Tax Refund  Cases,</li>\r\n  <li>Consultancy Regarding Tax Deductions on imports,  salaries, supplies, services etc.</li>\r\n</ol>\r\n<p><em>Sales Tax  Consultancy</em></p>\r\n<ol>\r\n  <li>Filing of Monthly Sales Tax Returns, </li>\r\n  <li>Appearance before Sales Tax Authorities, </li>\r\n  <li>Appeals and Revisions, </li>\r\n  <li>Consultancy in processing Sales Tax Refund  Cases,</li>\r\n  <li>Consultancy Regarding Tax Deductions on imports,  supplies, services etc.</li>\r\n</ol>\r\n<p><em>&nbsp;Custom  &amp; Excise Consultancy</em></p>\r\n<ul>\r\n  <li>Consultancy regarding Duty Structure</li>\r\n  <li>Consultancy to Importers &amp; Exporters  regarding levy of duties</li>\r\n  <li>Consultancy to International Investors regarding  Customs and Excise Laws</li>\r\n</ul>', 0);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (7, 'Information Technology Services', 'Under Construction', 1);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (8, 'Investment Consultancy', 'Under Construction', 1);
INSERT INTO `services` (`id`, `service`, `servicedetail`, `tmrc`) VALUES (9, 'Other Services', '<p><strong>Performance Evaluation (PE)</strong></p>\r\n<p>Performance  Evaluation is a tool measure the performance against the pre-defined standards.  We assist our clients in standard setting, monitoring and&nbsp;evaluating  performance against these standards and suggesting the actions plans to improve  performance. </p>\r\n<p><strong>Key  Elements of PE</strong>\r\n</p>\r\n<ol>\r\n  <li>Clearly defined performance standards </li>\r\n  <li>An effective monitoring system </li>\r\n  <li>Regular discussions of performance </li>\r\n  <li>Development of appropriate action plans after  the appraisal </li>\r\n</ol>\r\n<p><em>We conduct Performance Evaluation  in the following areas:</em></p>\r\n<ol>\r\n  <li>Human Resources Performance Evaluation and  Appraisal,</li>\r\n  <li>Evaluation of Purchase, Sales, Documentation,  Production, Business, Imports, Exports Procedures and their efficiency &amp;  effectiveness, </li>\r\n</ol>\r\n<strong>Research &amp; Development, Surveys, Public Opinion</strong>\r\n<ol>\r\n  <li>Selection of target group for survey</li>\r\n  <li>Preparation of questionnaires</li>\r\n  <li>Conducting survey</li>\r\n  <li>Gathering and compilation for the results from  the survey</li>\r\n  <li>Analysis of the results</li>\r\n  <li>Final recommendations</li>\r\n</ol>\r\n<p><strong>Services for Financial Institutions</strong></p>\r\n<p>We can provide following services  to the Banks and Financial Institutions:</p>\r\n<ol>\r\n  <li>Certification of Borrowers Accounts in  Accordance with the requirements of the Prudential Regulations,</li>\r\n  <li>Income Estimation,</li>\r\n  <li>Feasibility Studies for Leasing &amp; Financing,</li>\r\n  <li>Stock Verification, </li>\r\n  <li>Fixed Assets Verifications,</li>\r\n  <li>Financial Analysis,</li>\r\n  <li>Search Reports on the basis of Inspection of  files at SECP.</li>\r\n  <li>Registration and Vacation of Charges</li>\r\n</ol>', 0);

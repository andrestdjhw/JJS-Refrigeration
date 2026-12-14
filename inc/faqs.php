<?php
/**
 * FAQ de todas las páginas: banco de preguntas compartidas + la lista de cada página (6–10 por página).
 *
 * Decisión del equipo (11 dic 2026): ampliar las FAQ a 6–10 por página. El brief solo trae 1–6 por página (4.2–4.7,
 * 5b y 11.3), así que las preguntas nuevas se armaron con respuestas tomadas del mismo brief: copy de las páginas,
 * guion del chatbot (11.6) y artículos de Resources (11.13). No agregan datos nuevos; los únicos números son los de
 * la tabla 11.14. Las respuestas que dependen de un [CONFIRMAR] llevan 'claim' (sin confirmar = solo fuera de
 * producción). Marcadas con // NUEVA: pendientes de aprobación de 828.
 *
 * Uso: get_template_part('template-parts/faq', null, array('title_light' => …, 'title_bold' => …, 'items' => jjs_faqs('repair')));
 */

/** Banco de preguntas que se repiten en varias páginas. */
function jjs_faq_bank() {
  $d    = jjs_data();
  $area = esc_url(jjs_url('service-area'));
  $mnt  = esc_url(jjs_url('maintenance'));
  $ins  = esc_url(jjs_url('installation'));

  // TODO [CONFIRMAR con Juan]: tipo de contrato. true en site-data = mes a mes; false = anual (BRIEF 11.3).
  $contract = $d['claims']['contract_monthly'];

  return array(
    // BRIEF 4.2 / 5b
    'emergency'   => array('q' => 'Do you really answer emergency calls 24/7?', 'a' => "Yes. Our emergency line is answered 24/7. Call, tell us what's down, and we'll give you a real arrival window."),
    'nights'      => array('q' => 'Do you really answer at night and on weekends?', 'a' => "Yes. Our emergency line is answered 24/7. Call, tell us what's down, and we'll give you a real arrival window."),
    // TODO [CONFIRMAR]: si Juan tiene un tiempo de respuesta típico, agregarlo aquí.
    'fast'        => array('q' => 'How fast can you get here?', 'a' => "It depends on your location and the time of day. Call us, tell us what's down, and we'll give you a real arrival window. We don't promise times we can't keep."),
    // TODO [CONFIRMAR]: elegir respuesta de 11.3 (cobra $X / lo descuenta / precio por teléfono). En preview se usa la que no requiere cifra.
    'diagnostic'  => array('q' => 'Do you charge for a diagnostic visit?', 'a' => "Yes. We'll tell you the service call fee on the phone, before we schedule, so there are no surprises.", 'claim' => 'diagnostic_fee'),
    'residential' => array('q' => 'Do you work on residential refrigerators?', 'a' => 'No. We focus on commercial and industrial equipment for businesses.', 'claim' => 'residential_no'),
    // TODO [CONFIRMAR]: "Do you offer a warranty on repairs?" — "Yes. Our labor is covered for [plazo], and parts carry the manufacturer's warranty." Falta el plazo.
    'areas'       => array('q' => 'What areas do you cover?', 'a' => 'Businesses within 50 miles of Norwalk, across LA and Orange County. See our <a href="' . $area . '">service area</a>.'),

    // NUEVA — respuesta: chatbot 11.6 (precio).
    'price'       => array('q' => 'How much does a repair cost?', 'a' => 'Every job is different, so we give you the price after we diagnose the problem, and before any work starts.', 'claim' => 'cost_first'),
    // NUEVA — respuesta: How we work, paso 1.
    'call_info'   => array('q' => 'What should I have ready when I call?', 'a' => 'Call or send a request. A photo of the unit and its data plate helps us arrive with the right parts.'),
    // NUEVA — respuesta: Walk-in 4.5, sección 3.
    'wait'        => array('q' => 'What should I do while I wait for a technician?', 'a' => 'Keep the door closed as much as possible. Move the most valuable product to another cooler if you can. Check that nothing is blocking the evaporator fans or the door. Write down any error code on the controller and send us a photo of the data plate on the condensing unit.'),
    // NUEVA — respuesta: hero del Home.
    'equipment'   => array('q' => 'What equipment do you work on?', 'a' => "JJ's Refrigeration repairs, installs and maintains walk-in coolers and freezers, reach-ins and ice machines for restaurants, grocers and food businesses across LA and Orange County."),
    // NUEVA — respuesta: Industries 4.8, #manufacturers-distributors.
    'industrial'  => array('q' => 'Do you work on industrial refrigeration?', 'a' => 'Yes. We service and install walk-in coolers and freezers and industrial refrigeration systems for food businesses across the Vernon, Commerce, Santa Fe Springs and City of Industry corridor.'),
    // NUEVA — respuesta: chatbot 11.6 (mantenimiento).
    'maint_plans' => array('q' => 'Do you offer maintenance plans?', 'a' => 'Yes. We offer monthly and quarterly maintenance for walk-ins, reach-ins and ice machines. Every visit is documented. See <a href="' . $mnt . '">maintenance plans</a>.'),
    // NUEVA — respuesta: chatbot 11.6 (instalación).
    'install'     => array('q' => 'Do you install new equipment?', 'a' => 'Yes. We install walk-ins, reach-ins, ice machines and industrial refrigeration for new builds and upgrades. Tell us about the project and we\'ll set up a site visit. See <a href="' . $ins . '">installation</a>.'),
    // NUEVA — respuesta: Repair 4.2, sección 5.
    'repair_or_replace' => array('q' => 'Should I repair or replace my equipment?', 'a' => "Not every old unit needs to be replaced, and not every repair is worth it. We look at the age of the equipment, the cost of the repair, energy use and how often it's failing, then give you an honest recommendation. If a repair makes sense, we fix it. If it doesn't, we'll explain why and quote the replacement."),
    // NUEVA — respuesta: artículo 2 (11.13). 10–15 años está en la tabla 11.14.
    'lifespan'    => array('q' => 'How long does commercial refrigeration last?', 'a' => 'Most commercial refrigeration lasts 10 to 15 years with good maintenance. A unit in the first half of that range is almost always worth repairing. Near the end, a big repair deserves a second look.'),
    // NUEVA — respuesta: About 4.10, valores.
    'explain'     => array('q' => "Will you explain what's wrong before you fix it?", 'a' => "Yes. You'll know what failed and why, in plain language."),
    'cost_first'  => array('q' => 'Will I know the cost before the work starts?', 'a' => 'Yes. You approve the cost before the work starts.', 'claim' => 'cost_first'),
    'documented'  => array('q' => 'Do you document the work?', 'a' => 'Yes. Notes and photos of the work, plus anything we saw that could fail next.', 'claim' => 'photo_reports'),
    // NUEVA — respuesta: Maintenance 4.3, sección 5.
    'locations'   => array('q' => 'Can you service all of my locations?', 'a' => 'Yes. If you manage several locations, we can put all of them on one schedule with one point of contact.'),
    // NUEVA — respuesta: 11.3 (Installation).
    'gc'          => array('q' => 'Can you work with my general contractor?', 'a' => "Yes. We work as the refrigeration subcontractor on build-outs and remodels and coordinate with your contractor's schedule."),
    // NUEVA — respuesta: Service Area 4.11, sección 4.
    'outside'     => array('q' => "What if my business is outside your area?", 'a' => "For installation projects and businesses with several locations, we can travel farther. Tell us about the project and we'll let you know."),
    // NUEVA — respuesta: Maintenance 4.3, sección 2.
    'records'     => array('q' => 'Will I have records for health inspections?', 'a' => 'Yes. Every visit is documented, so you have proof of temperature checks and service when you need it.'),
    // NUEVA — respuesta: Ice Machine 4.6, sección 3.
    'ice_scale'   => array('q' => 'Why does scale build up in ice machines?', 'a' => 'Hard water in Southern California builds up scale fast. Regular cleaning and sanitizing keeps your ice safe, your machine making ice at full capacity and your health inspector happy.', 'claim' => 'ice_cleaning'),
    // NUEVA — respuesta: artículo 1 (11.13).
    'nonstop'     => array('q' => 'Why does my compressor run nonstop?', 'a' => "A healthy system cycles on and off. If the condensing unit never stops, it's working too hard, usually because of a dirty condenser coil, low refrigerant or a failing component."),
    'door_seal'   => array('q' => "Why does a door that doesn't seal matter?", 'a' => "Torn gaskets, bent hinges or a door that doesn't close on its own let warm air in all day. You'll see frost around the frame and the compressor running longer."),

    // BRIEF 4.3 / 11.3 (Maintenance)
    'contract'    => array(
      'q'     => 'Do I have to sign a long contract?',
      'a'     => $contract === false
        ? "Plans are annual, so we can schedule your visits and keep your equipment history in one place. Tell us what you need and we'll walk you through the terms."
        : "No. Plans run month to month, and you can cancel with 30 days' notice.",
      'claim' => $contract === null ? 'contract_monthly' : '',
    ),
  );
}

/** Preguntas propias de cada página (o claves del banco) en el orden en que se muestran. */
function jjs_faqs($page) {
  $b = jjs_faq_bank();
  $d = jjs_data();

  $pages = array(
    'home' => array(
      $b['emergency'], $b['fast'], $b['diagnostic'], $b['residential'], $b['areas'],
      $b['equipment'], $b['industrial'], $b['maint_plans'], $b['install'],
      // NUEVA — respuesta: subtítulo de Contact 4.12.
      array('q' => 'How do I request service?', 'a' => "Equipment down right now? Call us, 24/7. For everything else, send the form and we'll call you back to schedule."),
    ),

    'repair' => array(
      $b['nights'], $b['fast'], $b['diagnostic'], $b['price'], $b['residential'],
      // NUEVA — respuesta: Repair 4.2, sección 2.
      array('q' => 'What are the signs my equipment needs a repair?', 'a' => 'Not holding temperature or running warm, running nonstop or short-cycling, ice building up on the evaporator coil, water leaking inside or under the unit, new noises from the compressor or fans, error codes or alarms, and higher electric bills with no change in use. Caught early, most of these are a repair. Left alone, they become a replacement.'),
      // NUEVA — respuesta: Repair 4.2, sección 3.
      array('q' => 'What parts do you repair?', 'a' => 'Compressors, condensing units, evaporator coils and fans, thermostats and controls, defrost systems, refrigerant leaks, door gaskets, hinges and heaters, and expansion valves.'),
      $b['repair_or_replace'], $b['wait'], $b['areas'],
    ),

    'maintenance' => array(
      array('q' => 'How often should commercial refrigeration be serviced?', 'a' => "Most kitchens do well with quarterly visits. Grocery stores, high-volume operations and older equipment usually need monthly service. We'll recommend a schedule after we see your equipment."),
      array('q' => 'Do you service multiple locations?', 'a' => 'Yes. We can schedule all your locations under one plan and send reports for each site.', 'claim' => 'multi_site'),
      $b['contract'],
      // NUEVA — respuesta: Maintenance 4.3, sección 2.
      array('q' => 'Is preventive maintenance worth it?', 'a' => 'Dirty coils, worn gaskets and low refrigerant show up long before a failure. Commercial electricity in California costs nearly twice the national average. A clean, tuned system uses less of it.'),
      // NUEVA — respuesta: lista de Maintenance 4.3, sección 3.
      array('q' => 'What does a maintenance visit include?', 'a' => 'We clean condenser and evaporator coils, check refrigerant pressures and temperatures, inspect door gaskets, hinges and closers, check defrost cycles, drains and heaters, test thermostats and controls, and inspect fan motors and electrical connections. You get a written report with findings and recommendations.', 'claim' => 'visit_checklist'),
      // NUEVA — respuesta: chatbot 11.6.
      array('q' => 'What equipment does a maintenance plan cover?', 'a' => 'We offer monthly and quarterly maintenance for walk-ins, reach-ins and ice machines. Every visit is documented.'),
      $b['records'],
      // NUEVA — respuesta: Maintenance 4.3, sección 4.
      array('q' => 'How does a maintenance plan start?', 'a' => 'Every plan starts with a walkthrough of your equipment so we can build the right schedule.'),
      array('q' => 'Do you clean ice machines?', 'a' => 'Yes. Hard water in Southern California builds up scale fast. Regular cleaning and sanitizing keeps your ice safe, your machine making ice at full capacity and your health inspector happy.', 'claim' => 'ice_cleaning'),
    ),

    'installation' => array(
      array('q' => 'How long does a walk-in installation take?', 'a' => "It depends on the size, the site and whether it's a new build or a replacement. Most standard walk-ins are installed in a few days once the box and equipment are on site. Your written quote includes the timeline."),
      $b['gc'],
      array('q' => 'Do you handle permits?', 'a' => 'Yes. We pull the mechanical permits required for the refrigeration scope in your city.', 'claim' => 'permits'),
      // NUEVA — respuesta: Installation 4.4, sección 2.
      array('q' => 'What do you install?', 'a' => 'Walk-in coolers and freezers, condensing units and evaporators, reach-in refrigerators and freezers, ice machines and bins, industrial refrigeration for food production and cold storage, and equipment replacement and modernization.'),
      // NUEVA — respuesta: Installation 4.4, sección 3.
      array('q' => 'How does an installation project start?', 'a' => 'With a site visit. We look at your space, your volume and how your team uses the equipment. You get a written quote with equipment, scope and timeline.'),
      // NUEVA — respuesta: artículo 3 (11.13).
      array('q' => 'How do I know what size walk-in I need?', 'a' => "Look at your largest regular delivery, not your average. Your walk-in needs to hold that delivery plus what's already inside, without stacking product against the evaporator or blocking airflow. The right size depends on your space, your product and your workflow."),
      array('q' => 'Should I get a cooler, a freezer or a combination box?', 'a' => 'If you need both, a combination box with a shared wall can save space and cost compared to two separate units.'),
      array('q' => 'Is there a difference between indoor and outdoor walk-ins?', 'a' => 'Indoor and outdoor walk-ins need different panels and condensing units, and outdoor units need a weatherproof roof.'),
      // NUEVA — respuesta: artículo 2 (11.13).
      array('q' => 'When does replacing make more sense than repairing?', 'a' => 'When the compressor has failed on an older unit, the system keeps breaking down, or the equipment is too small for how your business works today.'),
      // NUEVA — respuesta: Installation 4.4, sección 3 (pasos 4 y 5).
      array('q' => 'What happens after the installation?', 'a' => 'We test, set temperatures and show your team how to keep it running. An optional maintenance plan protects the investment from day one.'),
    ),

    'walk-in' => array(
      array('q' => 'Why is my walk-in cooler not getting cold?', 'a' => 'The most common causes are a dirty condenser coil, a failed evaporator fan, a refrigerant leak, a bad door seal or a defrost problem. A technician needs to check pressures and temperatures to know which one.'),
      array('q' => 'Why is ice building up in my walk-in freezer?', 'a' => "Usually a defrost system problem, a door that isn't sealing or a drain line that's frozen. All three can be fixed, but they get worse if you wait."),
      // TODO [CONFIRMAR: marcas]: "Do you repair all walk-in brands?" — falta la respuesta con las marcas reales.
      // NUEVA — respuestas: artículo 1 (11.13). 35–38°F y 41°F están en la tabla 11.14.
      array('q' => 'What temperature should my walk-in cooler hold?', 'a' => "Most walk-in coolers sit at 35–38°F. Food safety rules require cold-holding at 41°F or below, so if you're seeing 40°F or higher, it can't wait."),
      array('q' => 'Why is there water on the floor of my walk-in?', 'a' => "Water inside or under the walk-in often means a clogged or frozen drain line, or a defrost cycle that isn't working right. It's also a slip hazard for your staff."),
      $b['nonstop'], $b['door_seal'],
      array('q' => 'What do new noises from my walk-in mean?', 'a' => 'Grinding, rattling or squealing from the fans or the compressor usually means a motor or bearing is wearing out. Replacing a fan motor is far cheaper than replacing a compressor.'),
      $b['wait'],
      // NUEVA — respuesta: Walk-in 4.5, sección 5.
      array('q' => 'Can you install a new walk-in?', 'a' => 'Yes. If your walk-in is past repair or too small for your operation, we also size and install new walk-in coolers and freezers. See <a href="' . esc_url(jjs_url('installation')) . '">installation</a>.'),
      $b['emergency'],
    ),

    'ice-machine' => array(
      array('q' => 'Why is my ice machine not making ice?', 'a' => 'Common causes are a dirty or scaled evaporator, a water supply problem, a failed water valve or pump, a bad sensor or a refrigeration issue. Some are simple fixes; all of them need a proper diagnosis.'),
      array('q' => 'How often should a commercial ice machine be cleaned?', 'a' => "At least every six months, and more often in high-volume kitchens or with hard water. Check your manufacturer's recommendation."),
      array('q' => 'Should I repair or replace my ice machine?', 'a' => "If the machine is fairly young and the repair is a part like a pump, valve or sensor, repair almost always makes sense. If it's old and the compressor or evaporator has failed, we'll compare the repair cost against a new unit and give you an honest recommendation."),
      $b['ice_scale'],
      // NUEVA — respuesta: Ice Machine 4.6, sección 2.
      array('q' => 'What ice machine problems do you fix?', 'a' => "Machines that aren't making ice or make very little, soft, cloudy or bad-tasting ice, machines that won't harvest, water leaking around the machine, ice bins that don't stay full, scale build-up and slime, and error lights or machines that keep shutting off."),
      // NUEVA — respuesta: subtítulo de Ice Machine 4.6.
      array('q' => 'Do you work with bars and hotels?', 'a' => 'Yes. We repair and maintain commercial ice machines for restaurants, cafés, bars and hotels.'),
      $b['maint_plans'], $b['install'], $b['call_info'], $b['emergency'],
    ),

    'reach-in' => array(
      array('q' => 'Why is my commercial refrigerator running but not cooling?', 'a' => "Often it's a dirty condenser coil, a failed fan motor, a bad door gasket or low refrigerant. Clean the condenser grill and make sure nothing blocks the airflow; if it still runs warm, call us."),
      array('q' => 'How long should a commercial reach-in last?', 'a' => 'Most commercial reach-ins last 10 to 15 years with regular maintenance. Clean condenser coils and good door gaskets make the biggest difference.'),
      array('q' => 'Can you fix a reach-in the same day?', 'a' => "Many reach-in repairs, like fan motors, thermostats, gaskets and relays, can be done in one visit if the part is available. If a part needs to be ordered, we'll tell you how long it will take before we leave."),
      array('q' => 'Do you repair prep tables and under-counter units?', 'a' => 'Yes. Sandwich and pizza prep tables and under-counter refrigerators use the same systems, and we repair them too.', 'claim' => 'prep_tables'),
      $b['nonstop'], $b['door_seal'], $b['lifespan'], $b['maint_plans'], $b['emergency'],
    ),

    'industries' => array(
      // NUEVA — respuesta: Maintenance 4.3, sección 5.
      array('q' => 'What types of businesses do you work with?', 'a' => 'Restaurants, grocery stores, hotels, schools, food manufacturers and distributors.'),
      $b['locations'], $b['gc'], $b['industrial'],
      // NUEVA — respuesta: Industries 4.8, #hotels.
      array('q' => 'Can you work with our facilities team?', 'a' => 'Yes. We work with your facilities team on scheduled service and repairs.'),
      $b['maint_plans'], $b['residential'], $b['emergency'], $b['areas'],
    ),

    'about' => array(
      // NUEVA — respuestas: About 4.10 (historia y valores) y datos confirmados del brief (sección 1).
      array('q' => "When was JJ's Refrigeration founded?", 'a' => "Juan has worked on commercial refrigeration for more than 12 years. In 2021 he started JJ's Refrigeration in Norwalk to do the work his way: show up, explain the problem clearly and fix it right."),
      array('q' => 'How big is your team?', 'a' => "JJ's is a team of four that repairs, maintains and installs commercial and industrial refrigeration across LA and Orange County, and answers emergency calls 24/7."),
      array('q' => 'Where are you located?', 'a' => "We're based in Norwalk, at " . esc_html(jjs_address_line()) . '. We serve businesses within 50 miles of Norwalk, across LA and Orange County.'),
      array('q' => 'How do most customers find you?', 'a' => 'Most of our customers found us the same way: another business owner told them to call us.'),
      array('q' => 'Do you only work on commercial equipment?', 'a' => 'We focus on commercial. Walk-ins, reach-ins and ice machines are what we do every day.'),
      $b['explain'], $b['cost_first'], $b['documented'], $b['emergency'],
    ),

    'service-area' => array(
      $b['areas'],
      // NUEVA — respuesta: Home 4.1, sección 8.
      array('q' => 'Which cities do you serve?', 'a' => 'From Vernon, Commerce and Santa Fe Springs to Long Beach, Anaheim and the San Gabriel Valley. Installations and multi-location accounts can go farther.'),
      $b['outside'],
      // BRIEF 11.3 (Service Area)
      array('q' => 'Do you charge extra to travel?', 'a' => 'There\'s no travel charge within 50 miles of Norwalk. Beyond that, travel is included in the project quote.', 'claim' => 'travel_fee'),
      array('q' => 'Do you serve the Inland Empire?', 'a' => "For installation projects and multi-location accounts, yes. Call us and we'll let you know.", 'claim' => 'inland_empire'),
      $b['industrial'], $b['locations'], $b['fast'], $b['emergency'],
    ),

    'contact' => array(
      // NUEVA — respuestas: Thank You 4.13 y textos del formulario (4.12).
      array('q' => 'What happens after I send the form?', 'a' => "We'll call you back to schedule. If your equipment is down and you can't wait, call us now at " . esc_html($d['phone']) . '. We answer emergency calls 24/7.'),
      $b['call_info'],
      array('q' => 'How will you use my information?', 'a' => "We'll only use your information to respond to your request. See our <a href=\"" . esc_url(jjs_url('privacy')) . '">privacy policy</a>.'),
      $b['emergency'], $b['price'], $b['diagnostic'], $b['residential'], $b['areas'],
    ),
  );

  return isset($pages[$page]) ? $pages[$page] : array();
}

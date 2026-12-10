<?php

namespace Database\Seeders;

/**
 * Static demo content: owners, restaurants and menus.
 * Each menu item: [category, name, description, price, emoji].
 * Images are generated as SVG placeholders by `php artisan demo:images` (no copyrighted photos).
 */
class DemoCatalog
{
    public static function owners(): array
    {
        return [
            ['name' => 'Marco Rossi', 'email' => 'owner@fooddelivery.test', 'phone' => '+1 555 0101'],
            ['name' => 'Aiko Tanaka', 'email' => 'owner2@fooddelivery.test', 'phone' => '+1 555 0102'],
            ['name' => 'Priya Nair', 'email' => 'owner3@fooddelivery.test', 'phone' => '+1 555 0103'],
        ];
    }

    public static function restaurants(): array
    {
        return [
            [
                'owner' => 0, 'slug' => 'bella-napoli', 'name' => 'Bella Napoli Pizzeria', 'cuisine' => 'Italian',
                'description' => 'Wood-fired Neapolitan pizza, fresh pasta and tiramisu made the way nonna taught us.',
                'address' => '12 Olive Street, Downtown', 'phone' => '+1 555 0111', 'fee' => 2.50, 'min' => 12, 'time' => 30,
                'hours' => ['11:00', '23:00'], 'colors' => ['#ef4444', '#f97316'], 'emoji' => '🍕',
                'menu' => [
                    ['Pizza', 'Margherita', 'San Marzano tomato, fior di latte mozzarella, fresh basil.', 11.50, '🍕'],
                    ['Pizza', 'Pepperoni Diavola', 'Spicy salami, mozzarella, chilli oil and oregano.', 13.90, '🍕'],
                    ['Pizza', 'Quattro Formaggi', 'Mozzarella, gorgonzola, parmesan and provolone.', 14.50, '🧀'],
                    ['Pizza', 'Funghi e Prosciutto', 'Cremini mushrooms, cooked ham, mozzarella.', 13.50, '🍄'],
                    ['Pasta', 'Spaghetti Carbonara', 'Guanciale, pecorino, egg yolk and black pepper.', 13.00, '🍝'],
                    ['Pasta', 'Lasagna al Forno', 'Slow-cooked beef ragù, béchamel, parmesan.', 14.00, '🍝'],
                    ['Pasta', 'Penne Arrabbiata', 'Spicy tomato sauce, garlic and parsley.', 10.50, '🍝'],
                    ['Starters', 'Garlic Bruschetta', 'Grilled ciabatta, tomato, garlic, basil.', 6.50, '🥖'],
                    ['Starters', 'Caprese Salad', 'Buffalo mozzarella, tomatoes, basil, olive oil.', 8.50, '🥗'],
                    ['Desserts', 'Tiramisu', 'Mascarpone cream, espresso-soaked savoiardi, cocoa.', 6.90, '🍰'],
                    ['Drinks', 'San Pellegrino', 'Sparkling mineral water, 500ml.', 2.50, '🥤'],
                ],
            ],
            [
                'owner' => 0, 'slug' => 'smokehouse-burger-co', 'name' => 'Smokehouse Burger Co.', 'cuisine' => 'Burgers',
                'description' => 'Smash burgers, hand-cut fries and thick shakes. Everything cooked to order on a flat-top grill.',
                'address' => '88 Main Avenue, Midtown', 'phone' => '+1 555 0112', 'fee' => 0, 'min' => 10, 'time' => 25,
                'hours' => ['10:00', '02:00'], 'colors' => ['#f59e0b', '#b45309'], 'emoji' => '🍔',
                'menu' => [
                    ['Burgers', 'Classic Smash Burger', 'Double beef patty, American cheese, pickles, house sauce.', 9.90, '🍔'],
                    ['Burgers', 'Smokehouse BBQ Burger', 'Beef, bacon, cheddar, onion ring, smoky BBQ sauce.', 12.50, '🍔'],
                    ['Burgers', 'Crispy Chicken Burger', 'Buttermilk fried chicken, slaw, spicy mayo.', 10.90, '🍔'],
                    ['Burgers', 'Mushroom Swiss Burger', 'Beef, sautéed mushrooms, Swiss cheese, garlic aioli.', 11.50, '🍔'],
                    ['Burgers', 'Beyond Veggie Burger', 'Plant-based patty, lettuce, tomato, vegan mayo.', 11.90, '🥬'],
                    ['Sides', 'Hand-cut Fries', 'Skin-on fries with sea salt.', 4.50, '🍟'],
                    ['Sides', 'Loaded Cheese Fries', 'Cheddar sauce, bacon bits, scallions.', 6.90, '🍟'],
                    ['Sides', 'Onion Rings', 'Beer-battered, served with ranch.', 5.50, '🧅'],
                    ['Sides', 'Chicken Wings (8pc)', 'Hot honey or classic BBQ glaze.', 9.50, '🍗'],
                    ['Shakes', 'Vanilla Bean Shake', 'Thick, creamy and old-school.', 5.90, '🥛'],
                    ['Shakes', 'Chocolate Peanut Butter Shake', 'Rich chocolate with a peanut butter swirl.', 6.50, '🍫'],
                    ['Drinks', 'Fountain Soda', 'Cola, lemon-lime or root beer.', 2.50, '🥤'],
                ],
            ],
            [
                'owner' => 0, 'slug' => 'casa-taco', 'name' => 'Casa Taco', 'cuisine' => 'Mexican',
                'description' => 'Street-style tacos on fresh corn tortillas, burritos the size of your forearm and zesty guacamole.',
                'address' => '5 Cantina Lane, Old Town', 'phone' => '+1 555 0113', 'fee' => 1.99, 'min' => 9, 'time' => 28,
                'hours' => ['11:00', '22:30'], 'colors' => ['#16a34a', '#eab308'], 'emoji' => '🌮',
                'menu' => [
                    ['Tacos', 'Carne Asada Tacos (3)', 'Grilled steak, onion, cilantro, salsa verde.', 10.50, '🌮'],
                    ['Tacos', 'Al Pastor Tacos (3)', 'Marinated pork, pineapple, onion.', 9.90, '🌮'],
                    ['Tacos', 'Baja Fish Tacos (3)', 'Crispy fish, cabbage slaw, chipotle crema.', 11.00, '🐟'],
                    ['Tacos', 'Veggie Tacos (3)', 'Roasted peppers, black beans, avocado.', 8.90, '🥑'],
                    ['Burritos & Bowls', 'Chicken Burrito', 'Rice, beans, grilled chicken, cheese, pico de gallo.', 10.90, '🌯'],
                    ['Burritos & Bowls', 'Carnitas Burrito Bowl', 'Slow-cooked pork over cilantro-lime rice.', 11.50, '🥣'],
                    ['Burritos & Bowls', 'Beef Quesadilla', 'Melted cheese and seasoned beef in a flour tortilla.', 9.50, '🧀'],
                    ['Starters', 'Chips & Guacamole', 'Fresh-smashed avocado, lime, tortilla chips.', 6.50, '🥑'],
                    ['Starters', 'Elote (Street Corn)', 'Grilled corn, cotija, chilli, lime, mayo.', 4.90, '🌽'],
                    ['Starters', 'Nachos Supreme', 'Cheese, jalapeños, beans, sour cream, salsa.', 8.90, '🧀'],
                    ['Drinks', 'Horchata', 'Cinnamon rice milk, served cold.', 3.50, '🥛'],
                    ['Drinks', 'Mango Agua Fresca', 'Fresh mango, lime and mint.', 3.90, '🥭'],
                ],
            ],
            [
                'owner' => 1, 'slug' => 'sakura-sushi-bar', 'name' => 'Sakura Sushi Bar', 'cuisine' => 'Japanese',
                'description' => 'Fresh nigiri, creative rolls and comforting ramen, prepared by chefs trained in Osaka.',
                'address' => '27 Cherry Blossom Road, Riverside', 'phone' => '+1 555 0121', 'fee' => 3.00, 'min' => 15, 'time' => 40,
                'hours' => ['12:00', '22:00'], 'colors' => ['#ec4899', '#8b5cf6'], 'emoji' => '🍣',
                'menu' => [
                    ['Sushi Rolls', 'California Roll (8pc)', 'Crab, avocado, cucumber, sesame.', 8.50, '🍣'],
                    ['Sushi Rolls', 'Spicy Tuna Roll (8pc)', 'Tuna, spicy mayo, cucumber, tempura flakes.', 9.50, '🍣'],
                    ['Sushi Rolls', 'Dragon Roll (8pc)', 'Shrimp tempura topped with eel and avocado.', 13.50, '🐉'],
                    ['Sushi Rolls', 'Rainbow Roll (8pc)', 'Assorted sashimi over a California roll.', 14.50, '🌈'],
                    ['Nigiri & Sashimi', 'Salmon Nigiri (2pc)', 'Hand-pressed rice with fresh Atlantic salmon.', 5.50, '🍣'],
                    ['Nigiri & Sashimi', 'Chef\'s Sashimi Platter', '12 pieces of the day\'s best fish.', 22.00, '🍱'],
                    ['Ramen & Rice', 'Tonkotsu Ramen', 'Rich pork broth, chashu, soft egg, nori, scallion.', 13.90, '🍜'],
                    ['Ramen & Rice', 'Chicken Katsu Curry', 'Crispy cutlet, Japanese curry sauce, rice.', 12.50, '🍛'],
                    ['Ramen & Rice', 'Teriyaki Salmon Bowl', 'Glazed salmon, steamed rice, pickled vegetables.', 14.00, '🍚'],
                    ['Starters', 'Gyoza (6pc)', 'Pan-fried pork dumplings with ponzu.', 6.50, '🥟'],
                    ['Starters', 'Edamame', 'Steamed soybeans with sea salt.', 4.50, '🫛'],
                    ['Drinks', 'Matcha Latte', 'Ceremonial-grade matcha with oat milk.', 4.90, '🍵'],
                ],
            ],
            [
                'owner' => 1, 'slug' => 'spice-route', 'name' => 'Spice Route', 'cuisine' => 'Indian',
                'description' => 'Slow-simmered curries, tandoor-fired breads and biryanis layered with saffron and spice.',
                'address' => '3 Saffron Court, East Market', 'phone' => '+1 555 0122', 'fee' => 2.00, 'min' => 12, 'time' => 35,
                'hours' => ['11:30', '23:30'], 'colors' => ['#f59e0b', '#dc2626'], 'emoji' => '🍛',
                'menu' => [
                    ['Curries', 'Butter Chicken', 'Tandoori chicken in a creamy tomato-butter sauce.', 13.50, '🍛'],
                    ['Curries', 'Lamb Rogan Josh', 'Kashmiri-style lamb braised with aromatic spices.', 15.50, '🍖'],
                    ['Curries', 'Palak Paneer', 'Cottage cheese cubes in spiced spinach gravy.', 11.90, '🥬'],
                    ['Curries', 'Chana Masala', 'Chickpeas simmered in tangy tomato-onion masala.', 10.50, '🫘'],
                    ['Curries', 'Prawn Malabar', 'Prawns in coconut and curry-leaf sauce.', 15.90, '🦐'],
                    ['Biryani', 'Chicken Dum Biryani', 'Fragrant basmati layered with marinated chicken.', 13.90, '🍚'],
                    ['Biryani', 'Vegetable Biryani', 'Seasonal vegetables, saffron rice and fried onions.', 11.50, '🍚'],
                    ['Breads & Sides', 'Garlic Naan', 'Tandoor-baked, brushed with garlic butter.', 3.50, '🫓'],
                    ['Breads & Sides', 'Samosa Chaat (2pc)', 'Crisp samosas, yoghurt, tamarind chutney.', 6.50, '🥟'],
                    ['Breads & Sides', 'Basmati Rice', 'Steamed long-grain rice.', 3.00, '🍚'],
                    ['Drinks', 'Mango Lassi', 'Chilled yoghurt drink with Alphonso mango.', 4.20, '🥭'],
                    ['Drinks', 'Masala Chai', 'Spiced milk tea.', 3.20, '🍵'],
                ],
            ],
            [
                'owner' => 1, 'slug' => 'golden-dragon-wok', 'name' => 'Golden Dragon Wok', 'cuisine' => 'Chinese',
                'description' => 'Sizzling wok classics, hand-pulled noodles and dim sum with that unmistakable wok hei.',
                'address' => '61 Lantern Way, Chinatown', 'phone' => '+1 555 0123', 'fee' => 1.50, 'min' => 10, 'time' => 32,
                'hours' => ['11:00', '22:00'], 'colors' => ['#dc2626', '#facc15'], 'emoji' => '🥡',
                'menu' => [
                    ['Wok Classics', 'Kung Pao Chicken', 'Diced chicken, peanuts, dried chillies, Sichuan pepper.', 12.50, '🌶️'],
                    ['Wok Classics', 'Sweet & Sour Pork', 'Crispy pork, pineapple, peppers, tangy sauce.', 12.00, '🍍'],
                    ['Wok Classics', 'Beef with Broccoli', 'Tender beef slices in oyster-ginger sauce.', 13.50, '🥦'],
                    ['Wok Classics', 'Mapo Tofu', 'Silken tofu, minced pork, fiery doubanjiang sauce.', 10.90, '🥘'],
                    ['Noodles & Rice', 'Chow Mein', 'Stir-fried egg noodles with vegetables and chicken.', 10.50, '🍜'],
                    ['Noodles & Rice', 'Dan Dan Noodles', 'Spicy sesame sauce, minced pork, preserved veg.', 11.50, '🍜'],
                    ['Noodles & Rice', 'Yangzhou Fried Rice', 'Shrimp, ham, egg and scallion wok-fried rice.', 9.90, '🍚'],
                    ['Dim Sum', 'Pork Xiao Long Bao (6pc)', 'Soup dumplings with ginger-vinegar dip.', 8.90, '🥟'],
                    ['Dim Sum', 'Shrimp Har Gow (4pc)', 'Translucent wrappers, plump prawn filling.', 7.90, '🥟'],
                    ['Dim Sum', 'Spring Rolls (4pc)', 'Crispy vegetable rolls with sweet chilli.', 5.50, '🥠'],
                    ['Soups', 'Hot & Sour Soup', 'Tofu, mushrooms, bamboo shoots and egg ribbons.', 5.90, '🍲'],
                    ['Drinks', 'Jasmine Tea', 'Pot of fragrant jasmine green tea.', 2.90, '🍵'],
                ],
            ],
            [
                'owner' => 2, 'slug' => 'green-bowl-kitchen', 'name' => 'Green Bowl Kitchen', 'cuisine' => 'Healthy',
                'description' => 'Colourful grain bowls, crisp salads and cold-pressed juices. Clean, fresh, and filling.',
                'address' => '19 Garden Plaza, Uptown', 'phone' => '+1 555 0131', 'fee' => 2.00, 'min' => 10, 'time' => 22,
                'hours' => ['08:00', '21:00'], 'colors' => ['#22c55e', '#0d9488'], 'emoji' => '🥗',
                'menu' => [
                    ['Bowls', 'Teriyaki Chicken Bowl', 'Brown rice, grilled chicken, edamame, carrot, sesame.', 12.50, '🥣'],
                    ['Bowls', 'Falafel Mezze Bowl', 'Falafel, hummus, quinoa, tabbouleh, tahini.', 11.50, '🧆'],
                    ['Bowls', 'Poke Salmon Bowl', 'Marinated salmon, avocado, mango, seaweed salad.', 13.90, '🐟'],
                    ['Bowls', 'Burrito Bowl (Vegan)', 'Black beans, corn, rice, guac, chipotle dressing.', 10.90, '🌯'],
                    ['Salads', 'Caesar Salad', 'Romaine, parmesan, garlic croutons, Caesar dressing.', 9.50, '🥗'],
                    ['Salads', 'Greek Salad', 'Cucumber, tomato, olives, feta, oregano vinaigrette.', 9.90, '🥒'],
                    ['Salads', 'Harvest Kale Salad', 'Kale, roasted squash, cranberries, pumpkin seeds.', 10.50, '🥬'],
                    ['Wraps', 'Grilled Veggie Wrap', 'Zucchini, peppers, hummus, spinach in a wholewheat wrap.', 8.90, '🌯'],
                    ['Wraps', 'Turkey Avocado Wrap', 'Sliced turkey, avocado, lettuce, light mayo.', 9.50, '🌯'],
                    ['Juices & Smoothies', 'Green Detox Juice', 'Cucumber, celery, spinach, apple, lemon.', 5.90, '🥤'],
                    ['Juices & Smoothies', 'Berry Protein Smoothie', 'Mixed berries, banana, whey, almond milk.', 6.50, '🍓'],
                ],
            ],
            [
                'owner' => 2, 'slug' => 'sweet-tooth-bakery', 'name' => 'Sweet Tooth Bakery & Café', 'cuisine' => 'Desserts',
                'description' => 'Fresh-baked cakes, cookies and pastries with specialty coffee. Baked in small batches every morning.',
                'address' => '7 Sugar Lane, Old Town', 'phone' => '+1 555 0132', 'fee' => 1.50, 'min' => 8, 'time' => 25,
                'hours' => ['17:00', '23:00'], 'colors' => ['#f472b6', '#a855f7'], 'emoji' => '🧁',
                'menu' => [
                    ['Cakes', 'Chocolate Fudge Cake Slice', 'Three layers of dark chocolate sponge and ganache.', 6.50, '🍰'],
                    ['Cakes', 'New York Cheesecake', 'Classic baked cheesecake with berry compote.', 6.90, '🍰'],
                    ['Cakes', 'Red Velvet Slice', 'Cream cheese frosting, velvety crumb.', 6.50, '🍰'],
                    ['Cakes', 'Carrot Cake Slice', 'Spiced sponge, walnuts, cream cheese icing.', 6.20, '🥕'],
                    ['Pastries', 'Butter Croissant', 'Flaky, golden and baked fresh.', 3.50, '🥐'],
                    ['Pastries', 'Cinnamon Roll', 'Warm roll with vanilla glaze.', 4.50, '🥯'],
                    ['Pastries', 'Pain au Chocolat', 'Laminated pastry with dark chocolate batons.', 3.90, '🥐'],
                    ['Cookies & Treats', 'Chocolate Chip Cookies (3)', 'Chewy centres, crisp edges, sea salt.', 5.50, '🍪'],
                    ['Cookies & Treats', 'Assorted Macarons (6)', 'Pistachio, raspberry, salted caramel & more.', 11.00, '🧁'],
                    ['Cookies & Treats', 'Brownie Box (4)', 'Fudgy brownies with walnut crumble.', 8.50, '🍫'],
                    ['Coffee', 'Flat White', 'Double espresso with silky steamed milk.', 3.90, '☕'],
                    ['Coffee', 'Iced Caramel Latte', 'Espresso, milk, caramel and ice.', 4.50, '🧋'],
                ],
            ],
        ];
    }
}

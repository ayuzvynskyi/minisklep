<?php
namespace app\controllers;

use yii\web\Controller;
use Yii;

class ShopController extends Controller
{
    private $products = [
        1 => ['name' => 'Telefon', 'price' => 1000, 'img' => '/images/telefon.jpg'],
        2 => ['name' => 'Laptop', 'price' => 2500, 'img' => '/images/laptop.jpg'],
        3 => ['name' => 'Słuchawki', 'price' => 300, 'img' => '/images/sluchawki.jpg'],
    ];

    private function getCart() {
        return Yii::$app->session->get('cart', []);
    }

    private function setCart($cart) {
        Yii::$app->session->set('cart', $cart);
    }

    public function actionIndex() {
        $cartCount = array_sum($this->getCart());
        return $this->render('index', [
            'products' => $this->products,
            'cartCount' => $cartCount
        ]);
    }

    public function actionAdd($id) {
        $cart = $this->getCart();
        if (!isset($cart[$id])) $cart[$id] = 1;
        else $cart[$id]++;
        $this->setCart($cart);
        return $this->redirect(['cart']);
    }

    public function actionRemove($id) {
        $cart = $this->getCart();
        if (isset($cart[$id])) unset($cart[$id]);
        $this->setCart($cart);
        return $this->redirect(['cart']);
    }

    public function actionCart() {
        $cart = $this->getCart();
        $total = 0;
        foreach ($cart as $id => $qty) {
            $total += $this->products[$id]['price'] * $qty;
        }
        return $this->render('cart', [
            'products' => $this->products,
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function actionCheckout() {
        $model = ['name'=>'','email'=>''];
        $success = false;

        if (Yii::$app->request->post()) {
            $model['name'] = Yii::$app->request->post('name');
            $model['email'] = Yii::$app->request->post('email');
            $success = true;
            Yii::$app->session->remove('cart');
        }

        return $this->render('checkout', [
            'model' => $model,
            'success' => $success
        ]);
    }
}

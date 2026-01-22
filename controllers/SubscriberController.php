<?php

namespace app\controllers;

use app\models\forms\TariffChangeForm;
use app\models\Locality;
use app\models\search\SubscriberSearch;
use app\models\Subscriber;
use app\models\Tariff;
use app\models\TariffChangeHistory;
use app\services\SubscriberService;
use DomainException;
use Throwable;
use Yii;
use yii\db\Exception as DbException;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SubscriberController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly SubscriberService $subscriberService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index'         => ['GET'],
                    'view'          => ['GET'],
                    'create'        => ['GET', 'POST'],
                    'change-tariff' => ['GET', 'POST'],
                    'toggle-block'  => ['POST'],
                    'history'       => ['GET'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel  = new SubscriberSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
            'localities'   => Locality::getDropdownItems(),
            'tariffs'      => Tariff::getDropdownList(),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findSubscriber($id);

        return $this->render('view', [
            'model'   => $model,
            'tariffs' => Tariff::getDropdownList(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Subscriber();

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            try {
                $subscriber = $this->subscriberService->create(
                    fullName:     $post['Subscriber']['full_name']       ?? '',
                    localityId:   (int)($post['Subscriber']['locality_id'] ?? 0),
                    contractTail: $post['Subscriber']['contract_last6']  ?? '',
                    phone:        $post['Subscriber']['phone']           ?? '',
                    address:      $post['Subscriber']['address']         ?? '',
                    tariffId:     (int)($post['Subscriber']['tariff_id'] ?? 0)
                );

                Yii::$app->session->setFlash('success', 'Абонент успешно создан');
                return $this->redirect(['view', 'id' => $subscriber->id]);

            } catch (DomainException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            } catch (DbException|Throwable $e) {
                Yii::error($e, __METHOD__);
                Yii::$app->session->setFlash('error', 'Произошла ошибка при создании абонента');
            }
        }

        return $this->render('create', [
            'model'      => $model,
            'localities' => Locality::getDropdownItems(),
            'tariffs'    => Tariff::getDropdownList(),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionChangeTariff(int $id): Response|string
    {
        $subscriber = $this->findSubscriber($id);
        $model = new TariffChangeForm(['subscriber_id' => $id]);

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->subscriberService->changeTariff($id, $model->new_tariff_id);
                Yii::$app->session->setFlash('success', 'Тариф успешно изменён');
            } catch (DomainException|NotFoundHttpException $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            } catch (Throwable $e) {
                Yii::error($e, __METHOD__);
                Yii::$app->session->setFlash('error', 'Ошибка при смене тарифа');
            }

            return $this->redirect(['view', 'id' => $subscriber->id]);
        }

        return $this->renderAjax('_change_tariff_modal', [
            'model'      => $model,
            'tariffs'    => Tariff::getDropdownList(),
            'subscriber' => $subscriber,
        ]);
    }

    public function actionToggleBlock(int $id): Response
    {
        try {
            $isBlockedNow = $this->subscriberService->toggleBlock($id);

            Yii::$app->session->setFlash(
                'success',
                $isBlockedNow
                    ? 'Абонент заблокирован'
                    : 'Абонент разблокирован'
            );

        } catch (Throwable $e) {
            Yii::error($e, __METHOD__);
            Yii::$app->session->setFlash('error', 'Ошибка изменения статуса');
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionHistory(int $id): string
    {
        if (!Yii::$app->request->isAjax) {
            throw new NotFoundHttpException('Страница не найдена');
        }

        $history = TariffChangeHistory::find()
            ->where(['subscriber_id' => $id])
            ->with(['oldTariff', 'newTariff'])
            ->orderBy(['changed_at' => SORT_DESC])
            ->all();

        return $this->renderAjax('_history_modal', [
            'history' => $history,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    private function findSubscriber(int $id): Subscriber
    {
        $model = Subscriber::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Абонент не найден');
        }
        return $model;
    }
}

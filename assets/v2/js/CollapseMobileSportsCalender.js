function handlToggleeventListMobile() {
    const collapseEl = document.getElementById('eventListMobile');
    const collapseInstance = bootstrap.Collapse.getInstance(collapseEl);

    if (collapseInstance) {
      collapseInstance.toggle();
    } else {
      new bootstrap.Collapse(collapseEl);
    }
  };

  function handlToggleNotificationtListMobile() {
    const collapseEl = document.getElementById('notificationListMobile');
    const collapseInstance = bootstrap.Collapse.getInstance(collapseEl);

    if (collapseInstance) {
      collapseInstance.toggle();
    } else {
      new bootstrap.Collapse(collapseEl);
    }
  };